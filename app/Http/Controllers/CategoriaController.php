<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('instrumentos')->orderBy('nome')->get();

        return view('categorias.index', compact('categorias'));
    }

    public function show(Categoria $categoria)
    {
        $instrumentos = $categoria->instrumentos()->with('categoria')->orderBy('nome')->paginate(8);

        return view('categorias.show', compact('categoria', 'instrumentos'));
    }
}
