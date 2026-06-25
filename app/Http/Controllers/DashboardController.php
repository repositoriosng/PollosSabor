<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today()->toDateString();

        // Ventas de Hoy
        $ventasHoy = DB::table('ordenatencion')
            ->whereDate('fecha_hora_apertura', $hoy)
            ->where('estado', '!=', 'Anulado')
            ->sum('montototal');

        // Cantidad de Órdenes Hoy
        $ordenesHoy = DB::table('ordenatencion')
            ->whereDate('fecha_hora_apertura', $hoy)
            ->count();

        // Platos Vendidos Hoy
        $platosVendidosHoy = DB::table('detalle_orden')
            ->join('ordenatencion', 'detalle_orden.idorden', '=', 'ordenatencion.idorden')
            ->whereDate('ordenatencion.fecha_hora_apertura', $hoy)
            ->sum('detalle_orden.cantidad');

        // Estado de la Caja
        $cajaAbierta = DB::table('turnocaja')
            ->where('estado', 'Abierto')
            ->first();

        // Comandas Activas (En Cocina) - Solo las que faltan preparar o están en proceso
        $comandasActivas = DB::table('comanda')
            ->whereIn('estado', ['Pendiente', 'EnPreparacion'])
            ->whereDate('hora_entrada', '>=', $cajaAbierta ? Carbon::parse($cajaAbierta->fecha_apertura)->toDateString() : $hoy)
            ->count();

        // Últimas 5 Órdenes
        $ultimasOrdenes = DB::table('ordenatencion')
            ->orderByDesc('idorden')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'ventasHoy',
            'ordenesHoy',
            'platosVendidosHoy',
            'cajaAbierta',
            'comandasActivas',
            'ultimasOrdenes'
        ));
    }
}
