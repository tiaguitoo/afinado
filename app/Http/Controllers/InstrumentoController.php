<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Instrumento;
use Illuminate\Http\Request;

class InstrumentoController extends Controller
{
    public function index(Request $request)
    {
        $ordem = array_key_exists((string) $request->input('ordem'), Instrumento::ORDENS) ? $request->input('ordem') : 'recentes';
        [$coluna, $direcao] = Instrumento::ORDENS[$ordem];

        $instrumentos = Instrumento::with('categoria')
            ->pesquisar($request->input('q'))
            ->when($request->integer('categoria'), fn ($q, $id) => $q->where('categoria_id', $id))
            ->when(
                array_key_exists((string) $request->input('estado'), Instrumento::ESTADOS),
                fn ($q) => $q->where('estado', $request->input('estado'))
            )
            ->orderBy($coluna, $direcao)
            ->paginate(9)
            ->withQueryString();

        return view('instrumentos.index', [
            'instrumentos' => $instrumentos,
            'categorias'   => Categoria::orderBy('nome')->get(),
            'ordem'        => $ordem,
        ]);
    }

    public function show(Instrumento $instrumento)
    {
        $instrumento->load('categoria');

        $relacionados = Instrumento::where('categoria_id', $instrumento->categoria_id)
            ->whereKeyNot($instrumento->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        $eFavorito = auth()->check()
            && auth()->user()->favoritos()->whereKey($instrumento->id)->exists();

        return view('instrumentos.show', compact('instrumento', 'relacionados', 'eFavorito'));
    }
}
