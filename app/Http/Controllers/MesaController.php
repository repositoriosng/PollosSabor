<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index()
    {
        $mesas = Mesa::orderBy('idmesa')->get();
        return view('mesas.index', compact('mesas'));
    }

    public function create()
    {
        return view('mesas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1|max:20',
            'ubicacion' => 'required|string|max:255',
            'estado_mesa' => 'required|in:Disponible,Ocupada,Reservada,Mantenimiento',
        ]);

        Mesa::create($request->all());

        return redirect()->route('mesas.index')->with('success', 'Mesa creada correctamente.');
    }

    public function show(Mesa $mesa)
    {
        return view('mesas.show', compact('mesa'));
    }

    public function edit(Mesa $mesa)
    {
        return view('mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1|max:20',
            'ubicacion' => 'required|string|max:255',
            'estado_mesa' => 'required|in:Disponible,Ocupada,Reservada,Mantenimiento',
        ]);

        $mesa->update($request->all());

        return redirect()->route('mesas.index')->with('success', 'Mesa actualizada correctamente.');
    }

    public function destroy(Mesa $mesa)
    {
        $mesa->delete();
        return redirect()->route('mesas.index')->with('success', 'Mesa eliminada correctamente.');
    }

    public function mapa()
    {
        $mesas = Mesa::orderBy('ubicacion')->orderBy('idmesa')->get();
        return view('mesas.mapa', compact('mesas'));
    }

    public function seleccionarMesa(Request $request)
    {
        $mesa = Mesa::findOrFail($request->idmesa);
        return response()->json([
            'idmesa' => $mesa->idmesa,
            'descripcion' => $mesa->descripcion,
            'capacidad' => $mesa->capacidad
        ]);
    }
}