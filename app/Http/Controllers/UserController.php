<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Perfil;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::with(['persona', 'perfil'])->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $perfiles = Perfil::where('estado', true)->get();
        return view('usuarios.create', compact('perfiles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nombre'   => 'required|string|max:100',
            'paterno'  => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email',
            'password' => 'required|min:8',
            'rol'      => 'required|string',
            'idperfil' => 'nullable|exists:perfiles,idperfil',
        ]);

        DB::beginTransaction();
        try {
            $idPersona = DB::table('persona')->insertGetId([
                'nombre'   => $request->Nombre,
                'paterno'  => $request->paterno,
                'materno'  => $request->materno ?? null,
                'mail'     => $request->email,
                'telefono' => $request->Telefono ?? null,
            ], 'idpersona');

            User::create([
                'idpersona' => $idPersona,
                'name'      => $request->Nombre . ' ' . $request->paterno,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'rol'       => $request->rol === 'Admin' ? 'Admin' : 'Usuario',
                'estado'    => true,
                'idperfil'  => $request->rol === 'Admin' ? null : $request->idperfil,
            ]);

            // Retrocompatibilidad con tabla antigua
            DB::table('usuario')->insert([
                'idpersona' => $idPersona,
                'login'     => $request->email,
                'password'  => Hash::make($request->password),
                'rol'       => $request->rol,
                'estado'    => true,
            ]);

            DB::commit();
            return redirect()->route('usuarios.index')->with('success', 'Usuario registrado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $usuario = User::with('persona')->findOrFail($id);
        $perfiles = Perfil::where('estado', true)->get();

        return view('usuarios.edit', compact('usuario', 'perfiles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'Nombre'   => 'required|string|max:100',
            'paterno'  => 'required|string|max:100',
            'email'    => 'required|email|max:150|unique:users,email,' . $user->id,
            'rol'      => 'required|string',
            'idperfil' => 'nullable|exists:perfiles,idperfil',
        ]);

        DB::beginTransaction();
        try {
            if ($user->idpersona) {
                DB::table('persona')->where('idpersona', $user->idpersona)->update([
                    'nombre'   => $request->Nombre,
                    'paterno'  => $request->paterno,
                    'materno'  => $request->materno ?? null,
                    'mail'     => $request->email,
                    'telefono' => $request->Telefono ?? null,
                ]);
            }

            $user->name     = $request->Nombre . ' ' . $request->paterno;
            $user->email    = $request->email;
            $user->rol      = $request->rol === 'Admin' ? 'Admin' : 'Usuario';
            $user->idperfil = $request->rol === 'Admin' ? null : $request->idperfil;
            $user->estado   = $request->has('estado');

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();

            // Retrocompatibilidad
            if ($user->idpersona) {
                DB::table('usuario')->where('idpersona', $user->idpersona)->update([
                    'login'  => $request->email,
                    'rol'    => $request->rol,
                    'estado' => $request->has('estado'),
                ]);
            }

            DB::commit();
            return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Protección: no puede eliminarse a sí mismo
        if ($user->id === auth()->id()) {
            return redirect()->route('usuarios.index')->with('error', 'No puedes eliminar tu propia cuenta de usuario.');
        }

        // Protección: no eliminar el último Admin
        if ($user->rol === 'Admin' && User::where('rol', 'Admin')->count() <= 1) {
            return redirect()->route('usuarios.index')->with('error', 'No puedes eliminar al único Administrador del sistema.');
        }

        DB::beginTransaction();
        try {
            $idPersona = $user->idpersona;

            $user->delete();

            if ($idPersona) {
                DB::table('usuario')->where('idpersona', $idPersona)->delete();
                DB::table('persona')->where('idpersona', $idPersona)->delete();
            }

            DB::commit();
            return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('usuarios.index')->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}