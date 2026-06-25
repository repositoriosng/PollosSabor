<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Insumo;
use App\Models\Almacen;
use App\Models\Producto;
use App\Models\UnidadMedida;
use Illuminate\Support\Facades\DB;

class AlmacenController extends Controller
{
    private function checkAdmin()
    {
        if (!auth()->user()->tienePermiso('almacen')) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
    }

    // ─── VISTA PRINCIPAL ────────────────────────────────────
    public function index()
    {
        $this->checkAdmin();
        $insumos   = Insumo::with(['almacenes', 'unidadMedida'])->get();
        $almacenes = Almacen::all();
        $productos = Producto::all();
        $unidades  = UnidadMedida::orderBy('nombre')->pluck('nombre')->toArray();

        $productosStock = DB::table('producto_almacen')
            ->join('producto', 'producto_almacen.idproducto', '=', 'producto.idproducto')
            ->join('almacen', 'producto_almacen.id_almacen', '=', 'almacen.id_almacen')
            ->select('producto_almacen.*', 'producto.nombre as producto_nombre', 'almacen.nombre as almacen_nombre')
            ->get();

        return view('almacen.index', compact('insumos', 'almacenes', 'productos', 'unidades', 'productosStock'));
    }

    // ─── GESTIÓN DE STOCK (insumo_almacen) ─────────────────

    // ─── GESTIÓN DE STOCK (insumo_almacen) ─────────────────

    public function storeStock(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'id_insumo'    => 'required|exists:insumos,id_insumo',
            'id_almacen'   => 'required|exists:almacen,id_almacen',
            'stock_actual' => 'required|numeric|min:0',
        ]);

        // Verificar si ya existe esa combinación
        $existe = DB::table('insumo_almacen')
            ->where('id_insumo', $request->id_insumo)
            ->where('id_almacen', $request->id_almacen)
            ->exists();

        if ($existe) {
            return redirect()->route('almacen.index')
                ->with('error', 'Ya existe un registro de stock para ese insumo en ese almacén. Usa "Ajustar Stock" para modificarlo.');
        }

        DB::table('insumo_almacen')->insert([
            'id_insumo'    => $request->id_insumo,
            'id_almacen'   => $request->id_almacen,
            'stock_actual' => $request->stock_actual,
        ]);

        return redirect()->route('almacen.index')->with('success', 'Stock asignado al almacén correctamente.');
    }

    public function updateStock(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'id_insumo'    => 'required|exists:insumos,id_insumo',
            'id_almacen'   => 'required|exists:almacen,id_almacen',
            'stock_actual' => 'required|numeric|min:0',
        ]);

        DB::table('insumo_almacen')
            ->where('id_insumo', $request->id_insumo)
            ->where('id_almacen', $request->id_almacen)
            ->update(['stock_actual' => $request->stock_actual]);

        return redirect()->route('almacen.index')->with('success', 'Stock actualizado correctamente.');
    }

    public function destroyStock(Request $request)
    {
        $this->checkAdmin();
        DB::table('insumo_almacen')
            ->where('id_insumo', $request->id_insumo)
            ->where('id_almacen', $request->id_almacen)
            ->delete();

        return redirect()->route('almacen.index')->with('success', 'Stock removido del almacén.');
    }

    // ─── GESTIÓN DE STOCK PRODUCTOS TERMINADOS (producto_almacen) ──

    public function storeProductoStock(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'idproducto' => 'required|exists:producto,idproducto',
            'id_almacen' => 'required|exists:almacen,id_almacen',
            'stock'      => 'required|integer|min:0',
        ]);

        $existe = DB::table('producto_almacen')
            ->where('idproducto', $request->idproducto)
            ->where('id_almacen', $request->id_almacen)
            ->exists();

        if ($existe) {
            return redirect()->route('almacen.index', ['tab' => 'terminados'])
                ->with('error', 'Ya existe un registro de stock para ese producto en ese almacén.');
        }

        DB::table('producto_almacen')->insert([
            'idproducto' => $request->idproducto,
            'id_almacen' => $request->id_almacen,
            'stock'      => $request->stock,
        ]);

        return redirect()->route('almacen.index', ['tab' => 'terminados'])->with('success', 'Stock asignado correctamente.');
    }

    public function updateProductoStock(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'idproducto' => 'required|exists:producto,idproducto',
            'id_almacen' => 'required|exists:almacen,id_almacen',
            'stock'      => 'required|integer|min:0',
        ]);

        DB::table('producto_almacen')
            ->where('idproducto', $request->idproducto)
            ->where('id_almacen', $request->id_almacen)
            ->update(['stock' => $request->stock]);

        return redirect()->route('almacen.index', ['tab' => 'terminados'])->with('success', 'Stock actualizado correctamente.');
    }

    public function destroyProductoStock(Request $request)
    {
        $this->checkAdmin();
        DB::table('producto_almacen')
            ->where('idproducto', $request->idproducto)
            ->where('id_almacen', $request->id_almacen)
            ->delete();

        return redirect()->route('almacen.index', ['tab' => 'terminados'])->with('success', 'Stock removido.');
    }
}
