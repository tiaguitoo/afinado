<x-layout titulo="Gerir instrumentos">
    <div class="contentor seccao">
        <div class="seccao__cabeca">
            <h1>Administração</h1>
            <a href="{{ route('admin.instrumentos.create') }}" class="btn btn--latao">Novo instrumento</a>
        </div>
        @include('admin._abas', ['ativa' => 'instrumentos'])

        <form method="GET" class="filtros__linha" style="margin-bottom:1rem">
            <div class="campo" style="flex:1;max-width:420px">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar instrumentos" aria-label="Pesquisar instrumentos">
            </div>
            <button class="btn btn--escuro" type="submit">Pesquisar</button>
        </form>

        <div class="tabela-caixa">
            <table>
                <thead>
                    <tr><th></th><th>Instrumento</th><th>Categoria</th><th>Preço</th><th>Stock</th><th>Estado</th><th>Ações</th></tr>
                </thead>
                <tbody>
                @forelse($instrumentos as $instrumento)
                    <tr>
                        <td><div class="miniatura"><x-imagem-instrumento :instrumento="$instrumento" /></div></td>
                        <td><strong>{{ $instrumento->nome }}</strong></td>
                        <td>{{ $instrumento->categoria->nome }}</td>
                        <td>{{ $instrumento->preco_formatado }}</td>
                        <td>{{ $instrumento->stock }}</td>
                        <td><span class="selo selo--{{ $instrumento->estado }}">{{ \App\Models\Instrumento::ESTADOS[$instrumento->estado] }}</span></td>
                        <td>
                            <div class="acoes">
                                <a href="{{ route('instrumentos.show', $instrumento) }}" class="btn btn--linha btn--pequeno">Ver</a>
                                <a href="{{ route('admin.instrumentos.edit', $instrumento) }}" class="btn btn--escuro btn--pequeno">Editar</a>
                                <form method="POST" action="{{ route('admin.instrumentos.destroy', $instrumento) }}"
                                      onsubmit="return confirm('Eliminar {{ e($instrumento->nome) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn--perigo btn--pequeno">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="suave">Nenhum instrumento encontrado.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $instrumentos->links('pagination.loja') }}
    </div>
</x-layout>
