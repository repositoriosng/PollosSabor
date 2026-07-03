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
                c.estado AS estado_comanda,
                c.prioridad,
                c.observaciones AS nota_comanda,
                oa.idorden,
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
            WHERE c.estado IN ('Pendiente', 'EnPreparacion')
              AND ic.estado <> 'Cancelado'
              AND {$condicionFecha}
            ORDER BY c.prioridad DESC, c.hora_entrada, c.idcomanda",
            [$paramFecha]
        );

        $comandas = [];
        foreach ($rows as $row) {
            $comandaId = $row->idcomanda;
            if (!isset($comandas[$comandaId])) {
                $comandas[$comandaId] = [
                    'idcomanda' => $row->idcomanda,
                    'area_cocina' => $row->area_cocina,
                    'hora_entrada' => $row->hora_entrada,
                    'estado_comanda' => $row->estado_comanda,
                    'prioridad' => $row->prioridad,
                    'nota_comanda' => $row->nota_comanda,
                    'idorden' => $row->idorden,
                    'idmesa' => $row->idmesa,
                    'tipo_orden' => $row->tipo_orden,
                    'items' => [],
                ];
            }
            $comandas[$comandaId]['items'][] = [
                'iditemcomanda' => $row->iditemcomanda,
                'producto' => $row->producto,
                'presentacion' => $row->presentacion,
                'cantidad' => $row->cantidad,
                'estado_item' => $row->estado_item,
                'nota_item' => $row->nota_item,
            ];
        }

        return view('cocina.index', ['comandas' => $comandas]);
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
            if ($items->every(fn($row) => $row->estado === 'Listo' || $row->estado === 'Cancelado')) {
                $comandaEstado = 'Listo';
            } elseif ($items->contains(fn($row) => $row->estado === 'EnPreparacion' || $row->estado === 'Listo')) {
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
}
