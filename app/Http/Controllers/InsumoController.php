<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Insumo;
use App\Models\Almacen;
use App\Models\UnidadMedida;
use Illuminate\Support\Facades\DB;

class InsumoController extends Controller
{
    private function checkAdmin()
    {
        if (!auth()->user()->tienePermiso('inventario')) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
    }

    public function index()
    {
        $this->checkAdmin();
        $insumos   = Insumo::with(['almacenes', 'unidadMedida'])->get();
        $almacenes = Almacen::all();
        $unidades  = UnidadMedida::orderBy('nombre')->get();

        return view('insumo.index', compact('insumos', 'almacenes', 'unidades'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'nombre'              => 'required|string|max:100',
            'id_unidad'           => 'required|exists:unidad_medida,id_unidad',
            'stock_minimo'        => 'required|numeric|min:0',
            'precio_costo_actual' => 'nullable|numeric|min:0',
        ]);

        $insumo = Insumo::create([
            'nombre'              => $request->nombre,
            'id_unidad'           => $request->id_unidad,
            'stock_minimo'        => $request->stock_minimo,
            'precio_costo_actual' => $request->precio_costo_actual ?? 0,
        ]);

        if ($request->filled('id_almacen_inicial') && $request->filled('stock_inicial')) {
            DB::table('insumo_almacen')->insert([
                'id_insumo'    => $insumo->id_insumo,
                'id_almacen'   => $request->id_almacen_inicial,
                'stock_actual' => $request->stock_inicial,
            ]);
        }

        return redirect()->route('insumos.index')->with('success', "Insumo «{$insumo->nombre}» registrado correctamente.");
    }

    public function update(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate([
            'nombre'              => 'required|string|max:100',
            'id_unidad'           => 'required|exists:unidad_medida,id_unidad',
            'stock_minimo'        => 'required|numeric|min:0',
            'precio_costo_actual' => 'nullable|numeric|min:0',
        ]);

        $insumo = Insumo::findOrFail($id);
        $insumo->update([
            'nombre'              => $request->nombre,
            'id_unidad'           => $request->id_unidad,
            'stock_minimo'        => $request->stock_minimo,
            'precio_costo_actual' => $request->precio_costo_actual ?? 0,
        ]);

        return redirect()->route('insumos.index')->with('success', "Insumo «{$insumo->nombre}» actualizado.");
    }

    public function destroy($id)
    {
        $this->checkAdmin();
        $insumo = Insumo::findOrFail($id);

        DB::table('insumo_almacen')->where('id_insumo', $id)->delete();
        DB::table('receta')->where('id_insumo', $id)->delete();
        $insumo->delete();

        return redirect()->route('insumos.index')->with('success', 'Insumo eliminado.');
    }
}
