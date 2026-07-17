<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Presentacion;
use App\Models\TipoPresentacion;
use App\Models\AreaCocina;
use App\Models\Insumo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    private function checkAdmin()
    {
        if (!auth()->user()->tienePermiso('inventario')) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
    }

    // ─── PRODUCTOS ─────────────────────────────────────────

    public function index()
    {
        $this->checkAdmin();
        $productos         = Producto::with(['categoria', 'subcategoria', 'presentaciones.tipoPresentacion', 'presentaciones.areaCocina'])->get();
        $categorias        = Categoria::orderBy('descripcion')->get();
        $tiposPresentacion = TipoPresentacion::orderBy('nombre')->get();
        $areasCocina       = AreaCocina::orderBy('nombre')->get();
        return view('inventario.index', compact('productos', 'categorias', 'tiposPresentacion', 'areasCocina'));
    }

    public function create()
    {
        $this->checkAdmin();
        $categorias        = Categoria::orderBy('descripcion')->get();
        $tiposPresentacion = TipoPresentacion::orderBy('nombre')->get();
        $areasCocina       = AreaCocina::orderBy('nombre')->get();
        $insumos           = Insumo::with('unidadMedida')->orderBy('nombre')->get();
        return view('inventario.create', compact('categorias', 'tiposPresentacion', 'areasCocina', 'insumos'));
    }

   public function store(Request $request)
{
    $this->checkAdmin();

    $request->validate([
        'nombre'       => 'required|string|max:100',
        'idcategoria'  => 'required|exists:categoria,idcategoria',
        'idsubcategoria'=> 'nullable|exists:subcategoria,idsubcategoria',
        'descripcion'  => 'nullable|string',
        'id_tipo'      => 'required|exists:tipo_presentacion,id_tipo',
        'precio_venta' => 'required|numeric|min:0',
        'id_area'      => 'required|exists:area_cocina,id_area',
        'imagen'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'insumos'      => 'nullable|array',
        'insumos.*.id_insumo'         => 'required_with:insumos|exists:insumos,id_insumo',
        'insumos.*.cantidad_requerida'=> 'required_with:insumos|numeric|min:0.01',
    ]);

    if ($request->filled('insumos')) {
        $insumoIds = array_column($request->insumos, 'id_insumo');
        if (count($insumoIds) !== count(array_unique($insumoIds))) {
            return back()->withInput()->with('error', 'No puedes agregar el mismo insumo más de una vez en la receta.');
        }
    }

    $rutaImagen = null;
    if ($request->hasFile('imagen')) {
        $rutaImagen = $request->file('imagen')->store('presentaciones', 'public');
    }

    DB::transaction(function() use ($request, $rutaImagen) {
        $producto = Producto::create([
            'nombre'      => $request->nombre,
            'descripcion' => $request->descripcion,
            'idcategoria' => $request->idcategoria,
            'idsubcategoria' => $request->idsubcategoria,
        ]);

        $presentacion = Presentacion::create([
            'idproducto'   => $producto->idproducto,
            'id_tipo'      => $request->id_tipo,
            'precio_venta' => $request->precio_venta,
            'id_area'      => $request->id_area,
            'disponible'   => true,
            'imagen'       => $rutaImagen,
        ]);

        if ($request->filled('insumos')) {
            $recetaRows = [];
            foreach ($request->insumos as $item) {
                if (empty($item['id_insumo']) || empty($item['cantidad_requerida'])) {
                    continue;
                }
                $recetaRows[] = [
                    'id_presentacion'    => $presentacion->id_presentacion,
                    'id_insumo'          => $item['id_insumo'],
                    'cantidad_requerida' => $item['cantidad_requerida'],
                ];
            }
            if (!empty($recetaRows)) {
                DB::table('receta')->insert($recetaRows);
            }
        }
    });

    return redirect()->route('inventario')->with('success', 'Producto, presentación y receta registrados correctamente.');
}
    public function update(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate([
            'nombre'      => 'required|string|max:100',
            'idcategoria' => 'required|exists:categoria,idcategoria',
            'idsubcategoria'=> 'nullable|exists:subcategoria,idsubcategoria',
            'descripcion' => 'nullable|string',
        ]);

        $producto = Producto::findOrFail($id);
        $producto->update([
            'nombre'      => $request->nombre,
            'descripcion' => $request->descripcion,
            'idcategoria' => $request->idcategoria,
            'idsubcategoria' => $request->idsubcategoria,
        ]);

        return redirect()->route('inventario')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        $this->checkAdmin();
        $producto = Producto::findOrFail($id);

        // Eliminar stock de producto terminado
        DB::table('producto_almacen')->where('idproducto', $id)->delete();

        // Eliminar presentaciones una por una para limpiar imágenes y recetas
        $presentaciones = $producto->presentaciones;
        foreach ($presentaciones as $pres) {
            DB::table('receta')->where('id_presentacion', $pres->id_presentacion)->delete();
            if ($pres->imagen && Storage::disk('public')->exists($pres->imagen)) {
                Storage::disk('public')->delete($pres->imagen);
            }
            $pres->delete();
        }

        $producto->delete();

        return redirect()->route('inventario')->with('success', 'Producto eliminado.');
    }

    // ─── PRESENTACIONES ────────────────────────────────────

    public function storePresentacion(Request $request, $idProducto)
    {
        $this->checkAdmin();
        $request->validate([
            'id_tipo'     => 'required|exists:tipo_presentacion,id_tipo',
            'precio_venta'=> 'required|numeric|min:0',
            'id_area'     => 'required|exists:area_cocina,id_area',
            'disponible'  => 'nullable|boolean',
            'imagen'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $createData = [
            'idproducto'   => $idProducto,
            'id_tipo'      => $request->id_tipo,
            'precio_venta' => $request->precio_venta,
            'id_area'      => $request->id_area,
            'disponible'   => $request->has('disponible'),
        ];

        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('presentaciones', 'public');
            $createData['imagen'] = $rutaImagen;
        }

        Presentacion::create($createData);

        return redirect()->route('inventario')->with('success', 'Presentación agregada correctamente.');
    }

    public function updatePresentacion(Request $request, $id)
    {
        $this->checkAdmin();
        $request->validate([
            'id_tipo'     => 'required|exists:tipo_presentacion,id_tipo',
            'precio_venta'=> 'required|numeric|min:0',
            'id_area'     => 'required|exists:area_cocina,id_area',
            'imagen'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $presentacion = Presentacion::findOrFail($id);
        
        $updateData = [
            'id_tipo'      => $request->id_tipo,
            'precio_venta' => $request->precio_venta,
            'id_area'      => $request->id_area,
            'disponible'   => $request->has('disponible'),
        ];

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($presentacion->imagen && Storage::disk('public')->exists($presentacion->imagen)) {
                Storage::disk('public')->delete($presentacion->imagen);
            }
            // Subir nueva imagen
            $rutaImagen = $request->file('imagen')->store('presentaciones', 'public');
            $updateData['imagen'] = $rutaImagen;
        }

        $presentacion->update($updateData);

        return redirect()->route('inventario')->with('success', 'Presentación actualizada.');
    }

    public function destroyPresentacion($id)
    {
        $this->checkAdmin();
        $presentacion = Presentacion::findOrFail($id);
        
        // Limpiar las recetas asociadas
        DB::table('receta')->where('id_presentacion', $presentacion->id_presentacion)->delete();

        // Eliminar imagen si existe
        if ($presentacion->imagen && Storage::disk('public')->exists($presentacion->imagen)) {
            Storage::disk('public')->delete($presentacion->imagen);
        }
        
        $presentacion->delete();
        return redirect()->route('inventario')->with('success', 'Presentación eliminada.');
    }
}