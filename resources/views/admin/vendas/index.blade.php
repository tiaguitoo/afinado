<x-layout titulo="Vendas">
    <div class="contentor seccao">
        <div class="seccao__cabeca"><h1>Administração</h1></div>
        @include('admin._abas', ['ativa' => 'vendas'])

        <div class="tabela-caixa">
            <table>
                <thead><tr><th>Data</th><th>Cliente</th><th>Instrumentos</th><th>Total</th></tr></thead>
                <tbody>
                @forelse($vendas as $venda)
                    <tr>
                        <td>{{ $venda->created_at->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $venda->user->name }}</strong><br><span class="suave">{{ $venda->user->email }}</span></td>
                        <td>
                            @foreach($venda->itens as $item)
                                {{ $item->quantidade }} × {{ $item->nome }}@if(! $loop->last)<br>@endif
                            @endforeach
                        </td>
                        <td><strong>{{ $venda->total_formatado }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="suave">Ainda não há vendas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $vendas->links('pagination.loja') }}
    </div>
</x-layout>
