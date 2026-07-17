<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComandaController extends Controller
{
    public function index()
    {
        $turnoAbierto = \App\Models\TurnoCaja::where('estado', 'Abierto')->first();
        if ($turnoAbierto) {
            $condicionFecha = "c.hora_entrada >= ?";
            $paramFecha = $turnoAbierto->fecha_apertura;
        } else {
            $condicionFecha = "DATE(c.hora_entrada) = ?";
            $paramFecha = now()->toDateString();
        }

        $rows = DB::select(
            "SELECT
                c.idcomanda,
                c.area_cocina,
                c.hora_entrada,
                c.prioridad,
                c.observaciones AS nota_comanda,
                oa.idorden,
                oa.correlativo_turno,
                oa.idmesa,
                oa.tipo_orden,
                ic.iditemcomanda,
                ic.cantidad,
                ic.estado AS estado_item,
                ic.observaciones AS nota_item,
                pt.id_presentacion,
                pr.nombre AS producto,
                tp.nombre AS presentacion
            FROM comanda c
            JOIN ordenatencion oa ON oa.idorden = c.idorden
            JOIN item_comanda ic ON ic.idcomanda = c.idcomanda
            JOIN detalle_orden dt ON dt.iddetalle = ic.iddetalle
            JOIN presentacion pt ON pt.id_presentacion = dt.id_presentacion
            JOIN tipo_presentacion tp ON tp.id_tipo = pt.id_tipo
            JOIN producto pr ON pr.idproducto = pt.idproducto
            WHERE oa.idorden IN (
                SELECT DISTINCT c_sub.idorden 
                FROM comanda c_sub 
                JOIN item_comanda ic_sub ON ic_sub.idcomanda = c_sub.idcomanda
                WHERE ic_sub.estado IN ('Pendiente', 'EnPreparacion', 'Listo')
            )
              AND ic.estado <> 'Cancelado'
              AND {$condicionFecha}
            ORDER BY oa.idorden, c.prioridad DESC, c.hora_entrada",
            [$paramFecha]
        );

        $ordenes = [];
        foreach ($rows as $row) {
            $ordenId = $row->idorden;
            if (!isset($ordenes[$ordenId])) {
                $ordenes[$ordenId] = [
                    'idorden' => $row->idorden,
                    'correlativo_turno' => $row->correlativo_turno,
                    'idmesa' => $row->idmesa,
                    'tipo_orden' => $row->tipo_orden,
                    'hora_entrada' => $row->hora_entrada,
                    'prioridad' => $row->prioridad,
                    'notas' => [],
                    'items' => [],
                    'estado_global' => 'Pendiente' // Se calcula luego
                ];
            }
            
            if ($row->nota_comanda && !in_array($row->nota_comanda, $ordenes[$ordenId]['notas'])) {
                $ordenes[$ordenId]['notas'][] = $row->nota_comanda;
            }

            $ordenes[$ordenId]['items'][] = [
                'iditemcomanda' => $row->iditemcomanda,
                'area_cocina' => $row->area_cocina,
                'producto' => $row->producto,
                'presentacion' => $row->presentacion,
                'cantidad' => $row->cantidad,
                'estado_item' => $row->estado_item,
                'nota_item' => $row->nota_item,
            ];
            
            // Mantener la hora más antigua como hora de entrada de la orden
            if (strtotime($row->hora_entrada) < strtotime($ordenes[$ordenId]['hora_entrada'])) {
                $ordenes[$ordenId]['hora_entrada'] = $row->hora_entrada;
            }
        }

        // Calcular estado global de la orden
        foreach ($ordenes as $id => &$orden) {
            $todosListos = true;
            $algunoEnPrep = false;

            foreach ($orden['items'] as $item) {
                if ($item['estado_item'] === 'EnPreparacion') {
                    $algunoEnPrep = true;
                }
                if ($item['estado_item'] !== 'Listo' && $item['estado_item'] !== 'Entregado') {
                    $todosListos = false;
                }
            }

            if ($todosListos) {
                $orden['estado_global'] = 'Listo';
            } elseif ($algunoEnPrep) {
                $orden['estado_global'] = 'EnPreparacion';
            } else {
                $orden['estado_global'] = 'Pendiente';
            }
        }
        unset($orden); // Romper referencia

        return view('cocina.index', ['ordenes' => $ordenes]);
    }

    public function updateItemStatus(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|string|in:Pendiente,EnPreparacion,Listo,Entregado,Cancelado',
        ]);

        $item = DB::table('item_comanda')->where('iditemcomanda', $id)->first();
        if (!$item) {
            return back()->with('error', 'Item de comanda no encontrado.');
        }

        DB::beginTransaction();
        try {
            DB::table('item_comanda')->where('iditemcomanda', $id)->update([
                'estado' => $request->input('estado'),
                'hora_inicio' => $request->input('estado') === 'EnPreparacion' ? now() : $item->hora_inicio,
                'hora_listo' => $request->input('estado') === 'Listo' ? now() : $item->hora_listo,
            ]);

            $items = DB::table('item_comanda')->where('idcomanda', $item->idcomanda)->get();
            $comandaEstado = 'Pendiente';
            
            // Si todos los items están en estado terminal
            if ($items->every(fn($row) => in_array($row->estado, ['Listo', 'Entregado', 'Cancelado']))) {
                // Si al menos uno es Listo, sigue en Listo, si no, si hay Entregado será Entregado
                if ($items->contains('estado', 'Listo')) {
                    $comandaEstado = 'Listo';
                } elseif ($items->contains('estado', 'Entregado')) {
                    $comandaEstado = 'Entregado';
                } else {
                    $comandaEstado = 'Cancelado';
                }
            } elseif ($items->contains(fn($row) => in_array($row->estado, ['EnPreparacion', 'Listo', 'Entregado']))) {
                $comandaEstado = 'EnPreparacion';
            }

            DB::table('comanda')->where('idcomanda', $item->idcomanda)->update(['estado' => $comandaEstado]);
            DB::commit();

            return back()->with('success', 'Estado del ítem actualizado.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'No se pudo actualizar el estado: ' . $e->getMessage());
        }
    }

    /**
     * Marca todos los ítems de una orden como "Entregado".
     * Esto permite que el card desaparezca del panel de cocina.
     */
    public function confirmarEntregado($idorden)
    {
        DB::beginTransaction();
        try {
            // Obtener el número de pedido del turno para el mensaje
            $orden = DB::table('ordenatencion')->where('idorden', $idorden)->first();
            $nroPedido = $orden->correlativo_turno ?? $idorden;

            // Obtener todas las comandas de esta orden
            $comandaIds = DB::table('comanda')
                ->where('idorden', $idorden)
                ->pluck('idcomanda');

            // Marcar todos los ítems activos como Entregado
            DB::table('item_comanda')
                ->whereIn('idcomanda', $comandaIds)
                ->whereNotIn('estado', ['Cancelado'])
                ->update([
                    'estado'     => 'Entregado',
                    'hora_listo' => now(),
                ]);

            // Marcar todas las comandas como Entregado
            DB::table('comanda')
                ->whereIn('idcomanda', $comandaIds)
                ->update(['estado' => 'Entregado']);

            DB::commit();
            return back()->with('success', "Pedido #{$nroPedido} marcado como entregado. ¡Buen trabajo!");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'No se pudo confirmar la entrega: ' . $e->getMessage());
        }
    }
}
