<?php

namespace App\Http\Controllers;

use App\Models\Categoria; // Importamos modelo categoria
use Illuminate\Http\Request;

class PruebaController extends Controller
{
    public function index()
    {
        // Traemos todas las categorías de la tabla Categoria
        $categorias = Categoria::all(); 
        
        // Enviamos los datos a una vista llamada 'prueba'
        return view('prueba', compact('categorias'));
    }
}
