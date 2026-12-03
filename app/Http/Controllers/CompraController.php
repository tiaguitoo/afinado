<?php

namespace App\Http\Controllers;

use App\Models\Instrumento;
use App\Models\Venda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    private const MAXIMO_POR_COMPRA = 10;

    public function index()
    {
        abort_if(auth()->user()->is_admin, 403, 'Os administradores não têm compras.');

        $vendas = auth()->user()->vendas()->with('itens')->latest()->paginate(10);

        return view('compras.index', compact('vendas'));
    }

    public function store(Request $request, Instrumento $instrumento)
    {
        abort_if($request->user()->is_admin, 403, 'Os administradores não podem comprar.');

        $dados = $request->validate([
            'quantidade' => ['required', 'integer', 'min:1', 'max:' . self::MAXIMO_POR_COMPRA],
        ], [
            'quantidade.required' => 'Escolha a quantidade.',
            'quantidade.integer'  => 'A quantidade tem de ser um número inteiro.',
            'quantidade.min'      => 'A quantidade mínima é :min.',
            'quantidade.max'      => 'Só pode comprar até :max unidades de cada vez.',
        ]);

        $quantidade = (int) $dados['quantidade'];

        $venda = DB::transaction(function () use ($request, $instrumento, $quantidade) {
            $abatidas = Instrumento::whereKey($instrumento->id)
                ->where('stock', '>=', $quantidade)
                ->decrement('stock', $quantidade);

            if ($abatidas === 0) {
                return null;
            }

            $atual = Instrumento::findOrFail($instrumento->id);

            $venda = Venda::create([
                'user_id' => $request->user()->id,
                'total'   => round((float) $atual->preco * $quantidade, 2),
            ]);

            $venda->itens()->create([
                'instrumento_id' => $atual->id,
                'nome'           => $atual->nome,
                'quantidade'     => $quantidade,
                'preco_unitario' => $atual->preco,
            ]);

            return $venda;
        });

        if (! $venda) {
            $instrumento->refresh();
            $mensagem = $instrumento->stock > 0
                ? "Só restam {$instrumento->stock} unidades deste instrumento. Escolha uma quantidade menor."
                : 'Este instrumento esgotou.';

            return back()->with('erro', $mensagem);
        }

        return redirect()->route('compras.index')->with(
            'sucesso',
            "Compra concluída: {$quantidade} × {$instrumento->nome}, total {$venda->total_formatado}."
        );
    }
}
