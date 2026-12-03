<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Instrumento;

class HomeController extends Controller
{
    public function index()
    {
        $destaque = Instrumento::with('categoria')->inRandomOrder()->first();

        $sugestoes = Instrumento::with('categoria')
            ->when($destaque, fn ($q) => $q->whereKeyNot($destaque->id))
            ->inRandomOrder()
            ->take(4)
            ->get();

        $categorias = Categoria::withCount('instrumentos')->orderBy('nome')->get();

        return view('home', compact('destaque', 'sugestoes', 'categorias'));
    }
}
