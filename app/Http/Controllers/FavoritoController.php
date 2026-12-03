<?php

namespace App\Http\Controllers;

use App\Models\Instrumento;

class FavoritoController extends Controller
{
    public function index()
    {
        abort_if(auth()->user()->is_admin, 403, 'Os administradores não têm favoritos.');

        $instrumentos = auth()->user()->favoritos()->with('categoria')->latest('favoritos.created_at')->paginate(9);

        return view('favoritos.index', compact('instrumentos'));
    }

    public function alternar(Instrumento $instrumento)
    {
        abort_if(auth()->user()->is_admin, 403, 'Os administradores não têm favoritos.');

        $resultado = auth()->user()->favoritos()->toggle($instrumento->id);
        $adicionado = count($resultado['attached']) > 0;

        return back()->with('sucesso', $adicionado ? 'Guardado nos favoritos.' : 'Removido dos favoritos.');
    }
}
