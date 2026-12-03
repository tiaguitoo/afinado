<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\InstrumentoRequest;
use App\Models\Categoria;
use App\Models\Instrumento;
use App\Services\ImagemService;
use Illuminate\Http\Request;

class InstrumentoController extends Controller
{
    public function index(Request $request)
    {
        $instrumentos = Instrumento::with('categoria')
            ->pesquisar($request->input('q'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.instrumentos.index', compact('instrumentos'));
    }

    public function create()
    {
        return view('admin.instrumentos.form', [
            'instrumento' => new Instrumento(['estado' => 'novo', 'stock' => 1]),
            'categorias'  => Categoria::orderBy('nome')->get(),
        ]);
    }

    public function store(InstrumentoRequest $request)
    {
        $dados = $request->safe()->except('imagem');
        $dados['imagem_url'] = ImagemService::guardar($request->file('imagem'));

        $instrumento = Instrumento::create($dados);

        return redirect()->route('instrumentos.show', $instrumento)->with('sucesso', 'Instrumento criado.');
    }

    public function edit(Instrumento $instrumento)
    {
        return view('admin.instrumentos.form', [
            'instrumento' => $instrumento,
            'categorias'  => Categoria::orderBy('nome')->get(),
        ]);
    }

    public function update(InstrumentoRequest $request, Instrumento $instrumento)
    {
        $dados = $request->safe()->except('imagem');

        if ($request->hasFile('imagem')) {
            $novaUrl = ImagemService::guardar($request->file('imagem'));
            ImagemService::apagar($instrumento->imagem_url);
            $dados['imagem_url'] = $novaUrl;
        }

        $instrumento->update($dados);

        return redirect()->route('instrumentos.show', $instrumento)->with('sucesso', 'Alterações guardadas.');
    }

    public function destroy(Instrumento $instrumento)
    {
        ImagemService::apagar($instrumento->imagem_url);
        $instrumento->delete();

        return redirect()->route('admin.instrumentos.index')->with('sucesso', 'Instrumento eliminado.');
    }
}
