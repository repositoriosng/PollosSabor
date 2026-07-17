<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\OrdenAtencion;
use App\Models\Pago;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $startDt   = $startDate . ' 00:00:00';
        $endDt     = $endDate . ' 23:59:59';

        // ─── TARJETAS DE RESUMEN ──────────────────────────────────────────────
        $ventasHoy = OrdenAtencion::whereDate('fecha_hora_apertura', Carbon::today())
            ->whereIn('estado', ['Cobrado', 'Completada'])
            ->sum('montototal');

        $ventasMes = OrdenAtencion::whereMonth('fecha_hora_apertura', Carbon::now()->month)
            ->whereYear('fecha_hora_apertura', Carbon::now()->year)
            ->whereIn('estado', ['Cobrado', 'Completada'])
            ->sum('montototal');

        // Mes anterior para comparativa
        $ventasMesAnterior = OrdenAtencion::whereMonth('fecha_hora_apertura', Carbon::now()->subMonth()->month)
            ->whereYear('fecha_hora_apertura', Carbon::now()->subMonth()->year)
            ->whereIn('estado', ['Cobrado', 'Completada'])
            ->sum('montototal');

        $crecimientoMes = $ventasMesAnterior > 0
            ? round((($ventasMes - $ventasMesAnterior) / $ventasMesAnterior) * 100, 1)
            : null;

        $ingresoContableMes = Pago::whereBetween('fecha_pago', [$startDt, $endDt])->sum('monto_pagado');

        // ─── PESTAÑA VENTAS ───────────────────────────────────────────────────

        // Ventas por día (histórico + predicción)
        $ventasPorDia = OrdenAtencion::select(
                DB::raw("CAST(fecha_hora_apertura AS DATE) as fecha"),
                DB::raw('SUM(montototal) as total')
            )
            ->whereBetween('fecha_hora_apertura', [$startDt, $endDt])
            ->whereIn('estado', ['Cobrado', 'Completada'])
            ->groupBy(DB::raw('CAST(fecha_hora_apertura AS DATE)'))
            ->orderBy(DB::raw('CAST(fecha_hora_apertura AS DATE)'))
            ->get();

        $fechasChart = [];
        $totalesChart = [];
        $prediccionChart = [];
        $acumulado = 0;
        $diasCount = 0;

        foreach ($ventasPorDia as $venta) {
            $fechasChart[]    = Carbon::parse($venta->fecha)->format('d/m');
            $totalesChart[]   = (float) $venta->total;
            $acumulado += (float) $venta->total;
            $diasCount++;
            $prediccionChart[] = round($acumulado / $diasCount, 2);
        }

        $promedioGeneral = $diasCount > 0 ? ($acumulado / $diasCount) : 0;
        if ($diasCount > 0) {
            $lastDate = Carbon::parse($ventasPorDia->last()->fecha);
            for ($i = 1; $i <= 3; $i++) {
                $fechasChart[]    = $lastDate->copy()->addDays($i)->format('d/m') . ' (Est)';
                $totalesChart[]   = null;
                $prediccionChart[] = round($promedioGeneral, 2);
            }
        }

        // Mapa de calor: ventas por hora del día
        $ventasPorHora = OrdenAtencion::select(
                DB::raw('EXTRACT(HOUR FROM fecha_hora_apertura)::integer as hora'),
                DB::raw('COUNT(*) as total_ordenes'),
                DB::raw('SUM(montototal) as total_ventas')
            )
            ->whereBetween('fecha_hora_apertura', [$startDt, $endDt])
            ->whereIn('estado', ['Cobrado', 'Completada'])
            ->groupBy(DB::raw('EXTRACT(HOUR FROM fecha_hora_apertura)::integer'))
            ->orderBy(DB::raw('EXTRACT(HOUR FROM fecha_hora_apertura)::integer'))
            ->get();

        $horasLabels = [];
        $horasData   = [];
        foreach (range(0, 23) as $h) {
            $horasLabels[] = sprintf('%02d:00', $h);
            $found = $ventasPorHora->firstWhere('hora', $h);
            $horasData[] = $found ? (int) $found->total_ordenes : 0;
        }

        // Ventas por tipo de orden (canal de venta)
        $ventasPorTipo = OrdenAtencion::select(
                'tipo_orden',
                DB::raw('COUNT(*) as total_ordenes'),
                DB::raw('SUM(montototal) as total_ventas')
            )
            ->whereBetween('fecha_hora_apertura', [$startDt, $endDt])
            ->whereIn('estado', ['Cobrado', 'Completada'])
            ->groupBy('tipo_orden')
            ->get();

        // Tabla detalle de ventas diarias
        $tablaVentasDiarias = OrdenAtencion::select(
                DB::raw('CAST(fecha_hora_apertura AS DATE) as fecha'),
                DB::raw('COUNT(*) as total_ordenes'),
                DB::raw('SUM(montototal) as total_ventas')
            )
            ->whereBetween('fecha_hora_apertura', [$startDt, $endDt])
            ->whereIn('estado', ['Cobrado', 'Completada'])
            ->groupBy(DB::raw('CAST(fecha_hora_apertura AS DATE)'))
            ->orderByDesc(DB::raw('CAST(fecha_hora_apertura AS DATE)'))
            ->get();

        // ─── PESTAÑA PRODUCTOS ────────────────────────────────────────────────
        $productosVendidos = DB::table('detalle_orden')
            ->join('ordenatencion', 'detalle_orden.idorden', '=', 'ordenatencion.idorden')
            ->join('presentacion', 'detalle_orden.id_presentacion', '=', 'presentacion.id_presentacion')
            ->join('producto', 'presentacion.idproducto', '=', 'producto.idproducto')
            ->join('tipo_presentacion', 'presentacion.id_tipo', '=', 'tipo_presentacion.id_tipo')
            ->select(
                'producto.nombre as producto_nombre',
                'tipo_presentacion.nombre as tipo_nombre',
                DB::raw('SUM(detalle_orden.cantidad) as total_cantidad'),
                DB::raw('SUM(detalle_orden.subtotal) as total_ingreso')
            )
            ->whereBetween('ordenatencion.fecha_hora_apertura', [$startDt, $endDt])
            ->whereIn('ordenatencion.estado', ['Cobrado', 'Completada'])
            ->where('detalle_orden.estado_item', '!=', 'Anulado')
            ->groupBy('producto.idproducto', 'producto.nombre', 'tipo_presentacion.id_tipo', 'tipo_presentacion.nombre')
            ->get();

        $topProductos    = $productosVendidos->sortByDesc('total_cantidad')->take(10)->values();
        $bottomProductos = $productosVendidos->sortBy('total_cantidad')->take(10)->values();
        $rankingCompleto = $productosVendidos->sortByDesc('total_cantidad')->values();

        // ─── PESTAÑA OPERACIONES ──────────────────────────────────────────────

        // Rendimiento por mesa
        $rendimientoMesas = DB::table('ordenatencion')
            ->join('mesa', 'ordenatencion.idmesa', '=', 'mesa.idmesa')
            ->select(
                'mesa.descripcion as mesa',
                DB::raw('COUNT(*) as total_ordenes'),
                DB::raw('SUM(ordenatencion.montototal) as total_ventas'),
                DB::raw('AVG(ordenatencion.montototal) as promedio_orden')
            )
            ->whereBetween('ordenatencion.fecha_hora_apertura', [$startDt, $endDt])
            ->whereIn('ordenatencion.estado', ['Cobrado', 'Completada'])
            ->whereNotNull('ordenatencion.idmesa')
            ->groupBy('mesa.idmesa', 'mesa.descripcion')
            ->orderByDesc('total_ventas')
            ->get();

        // Control de anulaciones
        $anulaciones = DB::table('detalle_orden')
            ->join('ordenatencion', 'detalle_orden.idorden', '=', 'ordenatencion.idorden')
            ->join('presentacion', 'detalle_orden.id_presentacion', '=', 'presentacion.id_presentacion')
            ->join('producto', 'presentacion.idproducto', '=', 'producto.idproducto')
            ->select(
                'producto.nombre as producto_nombre',
                DB::raw('SUM(detalle_orden.cantidad) as total_anulado'),
                DB::raw('SUM(detalle_orden.subtotal) as monto_anulado')
            )
            ->whereBetween('ordenatencion.fecha_hora_apertura', [$startDt, $endDt])
            ->where('detalle_orden.estado_item', 'Anulado')
            ->groupBy('producto.idproducto', 'producto.nombre')
            ->orderByDesc('monto_anulado')
            ->get();

        $totalAnulacionesMonto = $anulaciones->sum('monto_anulado');

        // ─── PESTAÑA CONTABILIDAD ─────────────────────────────────────────────

        // Ingresos por método de pago
        $ingresosPorMetodo = Pago::select(
                'metodo_pago',
                DB::raw('SUM(monto_pagado) as total'),
                DB::raw('COUNT(*) as cantidad')
            )
            ->whereBetween('fecha_pago', [$startDt, $endDt])
            ->groupBy('metodo_pago')
            ->get();

        // Top 5 mejores clientes
        $topClientes = DB::table('ordenatencion')
            ->join('persona', 'ordenatencion.idpersona_cliente', '=', 'persona.idpersona')
            ->join('cliente', 'persona.idpersona', '=', 'cliente.idpersona')
            ->select(
                'persona.nombre as nombre',
                'cliente.ci_nit',
                DB::raw('COUNT(*) as total_visitas'),
                DB::raw('SUM(ordenatencion.montototal) as total_gastado')
            )
            ->whereBetween('ordenatencion.fecha_hora_apertura', [$startDt, $endDt])
            ->whereIn('ordenatencion.estado', ['Cobrado', 'Completada'])
            ->whereNotNull('ordenatencion.idpersona_cliente')
            ->groupBy('persona.idpersona', 'persona.nombre', 'cliente.ci_nit')
            ->orderByDesc('total_gastado')
            ->limit(5)
            ->get();

        return view('reportes.index', compact(
            'startDate', 'endDate',
            // Resumen
            'ventasHoy', 'ventasMes', 'ingresoContableMes', 'crecimientoMes',
            // Ventas
            'fechasChart', 'totalesChart', 'prediccionChart',
            'horasLabels', 'horasData',
            'ventasPorTipo', 'tablaVentasDiarias',
            // Productos
            'topProductos', 'bottomProductos', 'rankingCompleto',
            // Operaciones
            'rendimientoMesas', 'anulaciones', 'totalAnulacionesMonto',
            // Contabilidad
            'ingresosPorMetodo', 'topClientes'
        ));
    }

    // ─── EXPORTACIONES ────────────────────────────────────────────────────────

    public function exportVentas(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = OrdenAtencion::select(
                DB::raw('DATE(fecha_hora_apertura) as Fecha'),
                DB::raw('COUNT(*) as Total_Ordenes'),
                DB::raw('SUM(montototal) as Total_Ventas_Bs')
            )
            ->whereBetween('fecha_hora_apertura', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereIn('estado', ['Cobrado', 'Completada'])
            ->groupBy('Fecha')
            ->orderByDesc('Fecha')
            ->get();

        $filename = 'ventas_' . $startDate . '_al_' . $endDate . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM para Excel
            fputcsv($file, ['Fecha', 'Total Ordenes', 'Total Ventas (Bs)']);
            foreach ($data as $row) {
                fputcsv($file, [$row->Fecha, $row->Total_Ordenes, number_format($row->Total_Ventas_Bs, 2)]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportProductos(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = DB::table('detalle_orden')
            ->join('ordenatencion', 'detalle_orden.idorden', '=', 'ordenatencion.idorden')
            ->join('presentacion', 'detalle_orden.id_presentacion', '=', 'presentacion.id_presentacion')
            ->join('producto', 'presentacion.idproducto', '=', 'producto.idproducto')
            ->join('tipo_presentacion', 'presentacion.id_tipo', '=', 'tipo_presentacion.id_tipo')
            ->select(
                'producto.nombre as Producto',
                'tipo_presentacion.nombre as Presentacion',
                DB::raw('SUM(detalle_orden.cantidad) as Cantidad_Vendida'),
                DB::raw('SUM(detalle_orden.subtotal) as Ingreso_Total_Bs')
            )
            ->whereBetween('ordenatencion.fecha_hora_apertura', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereIn('ordenatencion.estado', ['Cobrado', 'Completada'])
            ->where('detalle_orden.estado_item', '!=', 'Anulado')
            ->groupBy('producto.idproducto', 'producto.nombre', 'tipo_presentacion.id_tipo', 'tipo_presentacion.nombre')
            ->orderByDesc('Cantidad_Vendida')
            ->get();

        $filename = 'productos_' . $startDate . '_al_' . $endDate . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['Producto', 'Presentacion', 'Cantidad Vendida', 'Ingreso Total (Bs)']);
            foreach ($data as $row) {
                fputcsv($file, [$row->Producto, $row->Presentacion, $row->Cantidad_Vendida, number_format($row->Ingreso_Total_Bs, 2)]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportContabilidad(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = Pago::select(
                'fecha_pago',
                'metodo_pago',
                'monto_pagado',
                'nro_transaccion'
            )
            ->whereBetween('fecha_pago', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderByDesc('fecha_pago')
            ->get();

        $filename = 'contabilidad_' . $startDate . '_al_' . $endDate . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['Fecha Pago', 'Metodo de Pago', 'Monto Pagado (Bs)', 'Nro. Transaccion']);
            foreach ($data as $row) {
                fputcsv($file, [
                    $row->fecha_pago,
                    $row->metodo_pago,
                    number_format($row->monto_pagado, 2),
                    $row->nro_transaccion ?? '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportOperaciones(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $data = DB::table('ordenatencion')
            ->join('mesa', 'ordenatencion.idmesa', '=', 'mesa.idmesa')
            ->select(
                'mesa.descripcion as Mesa',
                DB::raw('COUNT(*) as Total_Ordenes'),
                DB::raw('SUM(ordenatencion.montototal) as Total_Ventas_Bs'),
                DB::raw('AVG(ordenatencion.montototal) as Promedio_Orden_Bs')
            )
            ->whereBetween('ordenatencion.fecha_hora_apertura', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereIn('ordenatencion.estado', ['Cobrado', 'Completada'])
            ->whereNotNull('ordenatencion.idmesa')
            ->groupBy('mesa.idmesa', 'mesa.descripcion')
            ->orderByDesc('Total_Ventas_Bs')
            ->get();

        $filename = 'operaciones_mesas_' . $startDate . '_al_' . $endDate . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['Mesa', 'Total Ordenes', 'Total Ventas (Bs)', 'Promedio por Orden (Bs)']);
            foreach ($data as $row) {
                fputcsv($file, [
                    $row->Mesa,
                    $row->Total_Ordenes,
                    number_format($row->Total_Ventas_Bs, 2),
                    number_format($row->Promedio_Orden_Bs, 2)
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
