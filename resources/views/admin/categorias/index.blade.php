<x-layout titulo="Gerir categorias">
    <div class="contentor seccao">
        <div class="seccao__cabeca">
            <h1>Administração</h1>
            <a href="{{ route('admin.categorias.create') }}" class="btn btn--latao">Nova categoria</a>
        </div>
        @include('admin._abas', ['ativa' => 'categorias'])

        <div class="tabela-caixa">
            <table>
                <thead><tr><th>Categoria</th><th>Descrição</th><th>Instrumentos</th><th>Ações</th></tr></thead>
                <tbody>
                @forelse($categorias as $categoria)
                    <tr>
                        <td><strong>{{ $categoria->nome }}</strong></td>
                        <td class="suave">{{ \Illuminate\Support\Str::limit($categoria->descricao, 70) }}</td>
                        <td>{{ $categoria->instrumentos_count }}</td>
                        <td>
                            <div class="acoes">
                                <a href="{{ route('categorias.show', $categoria) }}" class="btn btn--linha btn--pequeno">Ver</a>
                                <a href="{{ route('admin.categorias.edit', $categoria) }}" class="btn btn--escuro btn--pequeno">Editar</a>
                                <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}"
                                      onsubmit="return confirm('Eliminar a categoria {{ e($categoria->nome) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn--perigo btn--pequeno">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="suave">Ainda não há categorias.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
