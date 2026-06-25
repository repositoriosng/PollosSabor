<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Almacen;
use App\Models\UnidadMedida;
use App\Models\TipoPresentacion;
use App\Models\AreaCocina;
use Illuminate\Http\Request;

class SetupController extends Controller
{
    private function checkAdmin()
    {
        if (!auth()->user()->tienePermiso('setup')) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
    }

    public function index()
    {
        $this->checkAdmin();
        $categorias   = Categoria::withCount('productos')->orderBy('idcategoria')->get();
        $almacenes    = Almacen::all();
        $unidades     = UnidadMedida::orderBy('nombre')->get();
        $tiposPres    = TipoPresentacion::orderBy('nombre')->get();
        $areasCocina  = AreaCocina::orderBy('nombre')->get();

        return view('setup.index', compact('categorias', 'almacenes', 'unidades', 'tiposPres', 'areasCocina'));
    }

    // ─── CATEGORÍAS ────────────────────────────────────────

    public function storeCategoria(Request $request)
    {
        $this->checkAdmin();
        $request->validate(['descripcion' => 'required|string|max:100|unique:categoria,descripcion']);

        Categoria::create(['descripcion' => strtoupper($request->descripcion)]);

        return redirect()->route('setup.index', ['tab' => 'categorias'])->with('success', 'Categoría creada.');
    }

    public function updateCategoria(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate(['descripcion' => 'required|string|max:100|unique:categoria,descripcion,' . $id . ',idcategoria']);

        Categoria::findOrFail($id)->update(['descripcion' => strtoupper($request->descripcion)]);

        return redirect()->route('setup.index', ['tab' => 'categorias'])->with('success', 'Categoría actualizada.');
    }

    public function destroyCategoria($id)
    {
        $this->checkAdmin();
        $cat = Categoria::withCount('productos')->findOrFail($id);

        if ($cat->productos_count > 0) {
            return redirect()->route('setup.index', ['tab' => 'categorias'])
                ->with('error', "No se puede eliminar «{$cat->descripcion}» porque tiene {$cat->productos_count} producto(s) asignado(s).");
        }

        $cat->delete();
        return redirect()->route('setup.index', ['tab' => 'categorias'])->with('success', 'Categoría eliminada.');
    }

    // ─── ALMACENES ─────────────────────────────────────────

    public function storeAlmacen(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'nombre'    => 'required|string|max:100',
            'direccion' => 'nullable|string',
        ]);

        Almacen::create(['nombre' => $request->nombre, 'direccion' => $request->direccion]);

        return redirect()->route('setup.index', ['tab' => 'almacenes'])->with('success', 'Almacén creado.');
    }

    public function updateAlmacen(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate([
            'nombre'    => 'required|string|max:100',
            'direccion' => 'nullable|string',
        ]);

        Almacen::findOrFail($id)->update(['nombre' => $request->nombre, 'direccion' => $request->direccion]);

        return redirect()->route('setup.index', ['tab' => 'almacenes'])->with('success', 'Almacén actualizado.');
    }

    public function destroyAlmacen($id)
    {
        $this->checkAdmin();
        Almacen::findOrFail($id)->delete();
        return redirect()->route('setup.index', ['tab' => 'almacenes'])->with('success', 'Almacén eliminado.');
    }

    // ─── UNIDADES DE MEDIDA ────────────────────────────────

    public function storeUnidad(Request $request)
    {
        $this->checkAdmin();
        $request->validate(['nombre' => 'required|string|max:50|unique:unidad_medida,nombre']);

        UnidadMedida::create(['nombre' => ucfirst(strtolower($request->nombre))]);

        return redirect()->route('setup.index', ['tab' => 'unidades'])->with('success', 'Unidad de medida creada.');
    }

    public function updateUnidad(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate(['nombre' => 'required|string|max:50|unique:unidad_medida,nombre,' . $id . ',id_unidad']);

        UnidadMedida::findOrFail($id)->update(['nombre' => ucfirst(strtolower($request->nombre))]);

        return redirect()->route('setup.index', ['tab' => 'unidades'])->with('success', 'Unidad de medida actualizada.');
    }

    public function destroyUnidad($id)
    {
        $this->checkAdmin();
        UnidadMedida::findOrFail($id)->delete();
        return redirect()->route('setup.index', ['tab' => 'unidades'])->with('success', 'Unidad de medida eliminada.');
    }

    // ─── TIPOS DE PRESENTACIÓN ─────────────────────────────

    public function storeTipoPresentacion(Request $request)
    {
        $this->checkAdmin();
        $request->validate(['nombre' => 'required|string|max:100|unique:tipo_presentacion,nombre']);

        TipoPresentacion::create(['nombre' => ucfirst(strtolower($request->nombre))]);

        return redirect()->route('setup.index', ['tab' => 'tipospres'])->with('success', 'Tipo de presentación creado.');
    }

    public function updateTipoPresentacion(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate(['nombre' => 'required|string|max:100|unique:tipo_presentacion,nombre,' . $id . ',id_tipo']);

        TipoPresentacion::findOrFail($id)->update(['nombre' => ucfirst(strtolower($request->nombre))]);

        return redirect()->route('setup.index', ['tab' => 'tipospres'])->with('success', 'Tipo de presentación actualizado.');
    }

    public function destroyTipoPresentacion($id)
    {
        $this->checkAdmin();
        TipoPresentacion::findOrFail($id)->delete();
        return redirect()->route('setup.index', ['tab' => 'tipospres'])->with('success', 'Tipo de presentación eliminado.');
    }

    // ─── ÁREAS DE COCINA ───────────────────────────────────

    public function storeAreaCocina(Request $request)
    {
        $this->checkAdmin();
        $request->validate(['nombre' => 'required|string|max:80|unique:area_cocina,nombre']);

        AreaCocina::create(['nombre' => ucfirst(strtolower($request->nombre))]);

        return redirect()->route('setup.index', ['tab' => 'areascoc'])->with('success', 'Área de cocina creada.');
    }

    public function updateAreaCocina(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate(['nombre' => 'required|string|max:80|unique:area_cocina,nombre,' . $id . ',id_area']);

        AreaCocina::findOrFail($id)->update(['nombre' => ucfirst(strtolower($request->nombre))]);

        return redirect()->route('setup.index', ['tab' => 'areascoc'])->with('success', 'Área de cocina actualizada.');
    }

    public function destroyAreaCocina($id)
    {
        $this->checkAdmin();
        AreaCocina::findOrFail($id)->delete();
        return redirect()->route('setup.index', ['tab' => 'areascoc'])->with('success', 'Área de cocina eliminada.');
    }
}
