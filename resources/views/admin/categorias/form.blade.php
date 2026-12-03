@php $editar = $categoria->exists; @endphp
<x-layout :titulo="$editar ? 'Editar categoria' : 'Nova categoria'">
    <div class="contentor contentor--estreito seccao">
        <h1 style="margin-bottom:1.5rem">{{ $editar ? 'Editar ' . $categoria->nome : 'Nova categoria' }}</h1>

        <form method="POST" class="painel formulario"
              action="{{ $editar ? route('admin.categorias.update', $categoria) : route('admin.categorias.store') }}">
            @csrf
            @if($editar) @method('PUT') @endif

            <div class="campo">
                <label for="nome">Nome</label>
                <input id="nome" type="text" name="nome" value="{{ old('nome', $categoria->nome) }}" required>
                @error('nome')<p class="erro">{{ $message }}</p>@enderror
            </div>
            <div class="campo">
                <label for="descricao">Descrição (opcional)</label>
                <textarea id="descricao" name="descricao">{{ old('descricao', $categoria->descricao) }}</textarea>
                @error('descricao')<p class="erro">{{ $message }}</p>@enderror
            </div>

            <div class="acoes">
                <button type="submit" class="btn btn--escuro">{{ $editar ? 'Guardar alterações' : 'Criar categoria' }}</button>
                <a href="{{ route('admin.categorias.index') }}" class="btn btn--linha">Cancelar</a>
            </div>
        </form>
    </div>
</x-layout>
