<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function buscarAjax(Request $request)
    {
        $ci_nit = $request->query('ci_nit');
        
        if (!$ci_nit) {
            return response()->json(['encontrado' => false]);
        }

        $cliente = Cliente::with('persona')->where('ci_nit', $ci_nit)->first();

        if ($cliente && $cliente->persona) {
            return response()->json([
                'encontrado' => true,
                'nombre' => $cliente->persona->nombre,
                'paterno' => $cliente->persona->paterno,
                'materno' => $cliente->persona->materno,
            ]);
        }

        return response()->json(['encontrado' => false]);
    }
}
