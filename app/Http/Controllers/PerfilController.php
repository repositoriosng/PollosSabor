<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perfil;
use App\Models\User;

class PerfilController extends Controller
{
    public function index()
    {
        $perfiles = Perfil::with('users.persona')->get();
        return view('perfiles.index', compact('perfiles'));
    }

    public function create()
    {
        $usuarios = User::with('persona')->where('estado', true)->where('rol', '!=', 'Admin')->get();
        return view('perfiles.create', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:255|unique:perfiles,nombre',
            'permisos'     => 'nullable|array',
            'usuarios_ids' => 'nullable|array',
        ]);

        $perfil = Perfil::create([
            'nombre'   => $request->nombre,
            'permisos' => $request->permisos ?? [],
            'estado'   => $request->has('estado'),
        ]);

        // Solo actualizar idperfil, NO cambiar el rol original del usuario
        if ($request->filled('usuarios_ids')) {
            User::whereIn('id', $request->usuarios_ids)->update([
                'idperfil' => $perfil->idperfil,
            ]);
        }

        return redirect()->route('perfiles.index')->with('success', 'Perfil creado exitosamente.');
    }

    public function edit($id)
    {
        $perfil   = Perfil::with('users')->findOrFail($id);
        $usuarios = User::with('persona')->where('estado', true)->where('rol', '!=', 'Admin')->get();
        return view('perfiles.edit', compact('perfil', 'usuarios'));
    }

    public function update(Request $request, $id)
    {
        $perfil = Perfil::with('users')->findOrFail($id);

        $request->validate([
            'nombre'       => 'required|string|max:255|unique:perfiles,nombre,' . $perfil->idperfil . ',idperfil',
            'permisos'     => 'nullable|array',
            'usuarios_ids' => 'nullable|array',
        ]);

        $perfil->update([
            'nombre'   => $request->nombre,
            'permisos' => $request->permisos ?? [],
            'estado'   => $request->has('estado'),
        ]);

        // Desasignar todos los usuarios que tenían este perfil
        User::where('idperfil', $perfil->idperfil)->update(['idperfil' => null]);

        // Asignar los usuarios seleccionados (solo idperfil, sin cambiar rol)
        if ($request->filled('usuarios_ids')) {
            User::whereIn('id', $request->usuarios_ids)->update([
                'idperfil' => $perfil->idperfil,
            ]);
        }

        return redirect()->route('perfiles.index')->with('success', 'Perfil actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $perfil = Perfil::findOrFail($id);

        if ($perfil->users()->count() > 0) {
            return redirect()->route('perfiles.index')
                ->with('error', 'No se puede eliminar el perfil porque hay usuarios asociados. Reasígnalos primero.');
        }

        $perfil->delete();
        return redirect()->route('perfiles.index')->with('success', 'Perfil eliminado exitosamente.');
    }
}
