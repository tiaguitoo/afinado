<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('instrumentos')->orderBy('nome')->get();

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.form', ['categoria' => new Categoria()]);
    }

    public function store(CategoriaRequest $request)
    {
        Categoria::create($request->validated());

        return redirect()->route('admin.categorias.index')->with('sucesso', 'Categoria criada.');
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.form', compact('categoria'));
    }

    public function update(CategoriaRequest $request, Categoria $categoria)
    {
        $categoria->update($request->validated());

        return redirect()->route('admin.categorias.index')->with('sucesso', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->instrumentos()->exists()) {
            return back()->with('erro', 'Esta categoria ainda tem instrumentos. Mude-os de categoria ou elimine-os primeiro.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('sucesso', 'Categoria eliminada.');
    }
}
