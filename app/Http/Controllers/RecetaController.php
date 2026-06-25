<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presentacion;
use App\Models\Insumo;
use Illuminate\Support\Facades\DB;

class RecetaController extends Controller
{
    private function checkAdmin()
    {
        if (!auth()->user()->tienePermiso('inventario')) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
    }

    /**
     * Muestra la receta de una presentación específica.
     */
    public function show($idPresentacion)
    {
        $this->checkAdmin();

        $presentacion = Presentacion::with(['producto.categoria', 'tipoPresentacion', 'areaCocina'])->findOrFail($idPresentacion);

        // Insumos que ya están en la receta de esta presentación
        $receta = DB::table('receta')
            ->join('insumos', 'receta.id_insumo', '=', 'insumos.id_insumo')
            ->join('unidad_medida', 'insumos.id_unidad', '=', 'unidad_medida.id_unidad')
            ->where('receta.id_presentacion', $idPresentacion)
            ->select('receta.*', 'insumos.nombre as insumo_nombre', 'unidad_medida.nombre as unidad_medida')
            ->get();

        // Todos los insumos disponibles para agregar
        $insumos = Insumo::with('unidadMedida')->orderBy('nombre')->get();

        return view('receta.show', compact('presentacion', 'receta', 'insumos'));
    }

    /**
     * Agrega un insumo a la receta de una presentación.
     */
    public function store(Request $request, $idPresentacion)
    {
        $this->checkAdmin();
        $request->validate([
            'id_insumo'          => 'required|exists:insumos,id_insumo',
            'cantidad_requerida' => 'required|numeric|min:0.01',
        ]);

        $existe = DB::table('receta')
            ->where('id_presentacion', $idPresentacion)
            ->where('id_insumo', $request->id_insumo)
            ->exists();

        if ($existe) {
            return back()->with('error', 'Ese insumo ya está en la receta. Edítalo directamente.');
        }

        DB::table('receta')->insert([
            'id_presentacion'    => $idPresentacion,
            'id_insumo'          => $request->id_insumo,
            'cantidad_requerida' => $request->cantidad_requerida,
        ]);

        return back()->with('success', 'Insumo agregado a la receta.');
    }

    /**
     * Actualiza la cantidad de un insumo en la receta.
     */
    public function update(Request $request, $idPresentacion, $idInsumo)
    {
        $this->checkAdmin();
        $request->validate(['cantidad_requerida' => 'required|numeric|min:0.01']);

        DB::table('receta')
            ->where('id_presentacion', $idPresentacion)
            ->where('id_insumo', $idInsumo)
            ->update(['cantidad_requerida' => $request->cantidad_requerida]);

        return back()->with('success', 'Cantidad actualizada.');
    }

    /**
     * Elimina un insumo de la receta.
     */
    public function destroy($idPresentacion, $idInsumo)
    {
        $this->checkAdmin();

        DB::table('receta')
            ->where('id_presentacion', $idPresentacion)
            ->where('id_insumo', $idInsumo)
            ->delete();

        return back()->with('success', 'Insumo eliminado de la receta.');
    }
}
