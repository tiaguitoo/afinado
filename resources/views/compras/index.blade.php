<x-layout titulo="As minhas compras">
    <div class="contentor contentor--estreito seccao">
        <div class="seccao__cabeca">
            <h1>As minhas compras</h1>
            <p>{{ $vendas->total() }} {{ $vendas->total() === 1 ? 'compra' : 'compras' }}</p>
        </div>

        @forelse($vendas as $venda)
            <section class="painel venda" aria-label="Compra de {{ $venda->created_at->format('d/m/Y') }}">
                <div class="venda__cabeca">
                    <strong>Compra de {{ $venda->created_at->format('d/m/Y \à\s H:i') }}</strong>
                    <span class="preco">{{ $venda->total_formatado }}</span>
                </div>
                <div class="tabela-caixa venda__tabela">
                    <table>
                        <thead><tr><th>Instrumento</th><th>Quantidade</th><th>Preço</th><th>Subtotal</th></tr></thead>
                        <tbody>
                        @foreach($venda->itens as $item)
                            <tr>
                                <td>
                                    @if($item->instrumento)
                                        <a href="{{ route('instrumentos.show', $item->instrumento) }}">{{ $item->nome }}</a>
                                    @else
                                        {{ $item->nome }} <span class="suave">(já não está à venda)</span>
                                    @endif
                                </td>
                                <td>{{ $item->quantidade }}</td>
                                <td>{{ $item->preco_unitario_formatado }}</td>
                                <td>{{ $item->subtotal_formatado }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @empty
            <div class="vazio">
                <h3>Ainda não fez nenhuma compra</h3>
                <p class="suave">Escolha um instrumento e carregue em “Comprar”.</p>
                <a href="{{ route('instrumentos.index') }}" class="btn btn--escuro">Ver instrumentos</a>
            </div>
        @endforelse

        {{ $vendas->links('pagination.loja') }}
    </div>
</x-layout>
