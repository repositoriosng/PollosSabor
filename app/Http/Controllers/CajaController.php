<?php

namespace App\Http\Controllers;

use App\Models\TurnoCaja;
use App\Models\EgresoCaja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CajaController extends Controller
{
    public function index()
    {
        // Buscar si hay un turno abierto actualmente
        $turnoAbierto = TurnoCaja::where('estado', 'Abierto')->first();

        // Si hay turno abierto, calculamos ventas, egresos, etc.
        $ventas = 0;
        $egresos = 0;
        $arqueo = 0;

        if ($turnoAbierto) {
            // Calcular ventas del turno (esto requiere enlazar con ordenatencion/pagos en el futuro)
            // Por ahora, traemos la suma de ordenatencion que ocurran dentro del horario del turno
            // (Asumiendo que ordenatencion tiene montototal y fecha_hora_apertura)
            $ventas = DB::table('ordenatencion')
                ->where('fecha_hora_apertura', '>=', $turnoAbierto->fecha_apertura)
                ->where('estado', '!=', 'Anulado')
                ->sum('montototal');

            // Calcular egresos de la caja
            $egresos = EgresoCaja::where('idturno', $turnoAbierto->idturno)->sum('monto');

            // Arqueo actual = Base + Ventas - Egresos
            $arqueo = $turnoAbierto->monto_base + $ventas - $egresos;
        }

        // Obtener historial de turnos cerrados (últimos 10)
        $historialTurnos = TurnoCaja::with('cajero')
            ->where('estado', 'Cerrado')
            ->orderByDesc('idturno')
            ->take(10)
            ->get();

        return view('caja.index', compact('turnoAbierto', 'ventas', 'egresos', 'arqueo', 'historialTurnos'));
    }

    public function aperturar(Request $request)
    {
        $request->validate([
            'monto_base' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $turnoAbierto = TurnoCaja::where('estado', 'Abierto')->first();

        if ($turnoAbierto) {
            return back()->with('error', 'Ya existe una caja abierta.');
        }

        // En un sistema legacy idpersona_cajero vendría del usuario logueado
        // Si tienes Auth implementado con la tabla users:
        $idpersona = Auth::user()->idpersona ?? 1; // Asumimos un fallback si no hay persona

        TurnoCaja::create([
            'idpersona_cajero' => $idpersona,
            'fecha_apertura' => now(),
            'monto_base' => $request->monto_base,
            'observaciones' => $request->observaciones,
            'estado' => 'Abierto',
        ]);

        return redirect()->route('caja.index')->with('success', 'Caja aperturada exitosamente.');
    }

    public function egreso(Request $request)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.1',
            'concepto' => 'required|string|max:255',
            'comprobante_nro' => 'nullable|string|max:50',
        ]);

        $turnoAbierto = TurnoCaja::where('estado', 'Abierto')->first();

        if (!$turnoAbierto) {
            return back()->with('error', 'No se puede registrar un egreso sin una caja abierta.');
        }

        $idpersona = Auth::user()->idpersona ?? 1;

        EgresoCaja::create([
            'fecha_hora' => now(),
            'monto' => $request->monto,
            'concepto' => $request->concepto,
            'idpersona_usuario' => $idpersona,
            'comprobante_nro' => $request->comprobante_nro,
            'idturno' => $turnoAbierto->idturno,
        ]);

        return redirect()->route('caja.index')->with('success', 'Egreso registrado correctamente.');
    }

    public function cerrar(Request $request)
    {
        $request->validate([
            'monto_cierre_real' => 'required|numeric|min:0',
            'monto_cierre_sistema' => 'required|numeric|min:0',
        ]);

        $turnoAbierto = TurnoCaja::where('estado', 'Abierto')->first();

        if (!$turnoAbierto) {
            return back()->with('error', 'No hay ninguna caja abierta para cerrar.');
        }

        $diferencia = $request->monto_cierre_real - $request->monto_cierre_sistema;

        $turnoAbierto->update([
            'fecha_cierre' => now(),
            'monto_cierre_real' => $request->monto_cierre_real,
            'monto_cierre_sistema' => $request->monto_cierre_sistema,
            'diferencia' => $diferencia,
            'estado' => 'Cerrado',
        ]);

        return redirect()->route('caja.index')->with('success', 'Turno de caja cerrado exitosamente. Diferencia: Bs ' . number_format($diferencia, 2));
    }
}
