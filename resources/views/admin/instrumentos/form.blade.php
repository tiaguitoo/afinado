@php $editar = $instrumento->exists; @endphp
<x-layout :titulo="$editar ? 'Editar instrumento' : 'Novo instrumento'">
    <div class="contentor contentor--estreito seccao">
        <h1 style="margin-bottom:1.5rem">{{ $editar ? 'Editar ' . $instrumento->nome : 'Novo instrumento' }}</h1>

        <form method="POST" enctype="multipart/form-data" class="painel formulario"
              action="{{ $editar ? route('admin.instrumentos.update', $instrumento) : route('admin.instrumentos.store') }}">
            @csrf
            @if($editar) @method('PUT') @endif

            @if($errors->any())
                <div class="aviso aviso--erro" role="alert" style="margin:0">Há campos por corrigir. Veja as mensagens abaixo.</div>
            @endif

            <div class="formulario__duas">
                <div class="campo">
                    <label for="nome">Nome</label>
                    <input id="nome" type="text" name="nome" value="{{ old('nome', $instrumento->nome) }}" required>
                    @error('nome')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="categoria_id">Categoria</label>
                    <select id="categoria_id" name="categoria_id" required>
                        <option value="">Escolher…</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected((int) old('categoria_id', $instrumento->categoria_id) === $categoria->id)>{{ $categoria->nome }}</option>
                        @endforeach
                    </select>
                    @error('categoria_id')<p class="erro">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="formulario__duas">
                <div class="campo">
                    <label for="marca">Marca</label>
                    <input id="marca" type="text" name="marca" value="{{ old('marca', $instrumento->marca) }}" required>
                    @error('marca')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="modelo">Modelo (opcional)</label>
                    <input id="modelo" type="text" name="modelo" value="{{ old('modelo', $instrumento->modelo) }}">
                    @error('modelo')<p class="erro">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="campo">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" required>{{ old('descricao', $instrumento->descricao) }}</textarea>
                @error('descricao')<p class="erro">{{ $message }}</p>@enderror
            </div>

            <div class="formulario__duas">
                <div class="campo">
                    <label for="preco">Preço (€)</label>
                    <input id="preco" type="number" step="0.01" min="0" name="preco" value="{{ old('preco', $instrumento->preco) }}" required>
                    @error('preco')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="stock">Stock</label>
                    <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $instrumento->stock) }}" required>
                    @error('stock')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" required>
                        @foreach(\App\Models\Instrumento::ESTADOS as $valor => $texto)
                            <option value="{{ $valor }}" @selected(old('estado', $instrumento->estado) === $valor)>{{ $texto }}</option>
                        @endforeach
                    </select>
                    @error('estado')<p class="erro">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="campo">
                <label for="imagem">Imagem</label>
                @if($editar && $instrumento->imagem_url)
                    <div class="miniatura" style="width:120px;height:90px"><img src="{{ $instrumento->imagem_url }}" alt="Imagem atual"></div>
                @endif
                <input id="imagem" type="file" name="imagem" accept="image/jpeg,image/png,image/webp" @if(! $editar) required @endif>
                <p class="ajuda">JPG, PNG ou WebP, até 2 MB.{{ $editar ? ' Deixe vazio para manter a imagem atual.' : '' }}</p>
                @error('imagem')<p class="erro">{{ $message }}</p>@enderror
            </div>

            <div class="acoes">
                <button type="submit" class="btn btn--escuro">{{ $editar ? 'Guardar alterações' : 'Criar instrumento' }}</button>
                <a href="{{ route('admin.instrumentos.index') }}" class="btn btn--linha">Cancelar</a>
            </div>
        </form>
    </div>
</x-layout>
