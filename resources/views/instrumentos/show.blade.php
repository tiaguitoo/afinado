<x-layout :titulo="$instrumento->nome" :descricao="\Illuminate\Support\Str::limit($instrumento->descricao, 150)">
    <div class="contentor">
        <nav class="migalhas" aria-label="Localização">
            <a href="{{ route('instrumentos.index') }}">Instrumentos</a> /
            <a href="{{ route('categorias.show', $instrumento->categoria) }}">{{ $instrumento->categoria->nome }}</a> /
            {{ $instrumento->nome }}
        </nav>

        <article class="detalhe">
            <div class="detalhe__imagem"><x-imagem-instrumento :instrumento="$instrumento" /></div>

            <div class="detalhe__info">
                <h1>{{ $instrumento->nome }}</h1>
                @if($instrumento->modelo)
                    <p class="suave" style="margin:.4rem 0 0">{{ $instrumento->marca }}, modelo {{ $instrumento->modelo }}</p>
                @endif

                <span class="preco">{{ $instrumento->preco_formatado }}</span>

                <div class="detalhe__meta">
                    <span class="selo selo--{{ $instrumento->estado }}">{{ \App\Models\Instrumento::ESTADOS[$instrumento->estado] }}</span>
                    @if($instrumento->stock > 0)
                        <span class="suave">{{ $instrumento->stock === 1 ? 'Última unidade' : $instrumento->stock . ' em stock' }}</span>
                    @else
                        <span class="selo selo--esgotado">Esgotado</span>
                    @endif
                </div>

                <p style="max-width:60ch">{!! nl2br(e($instrumento->descricao)) !!}</p>

                <div class="detalhe__acoes">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn--escuro">Entrar para comprar</a>
                    @endguest

                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.instrumentos.edit', $instrumento) }}" class="btn btn--escuro">Editar</a>
                            <form method="POST" action="{{ route('admin.instrumentos.destroy', $instrumento) }}"
                                  onsubmit="return confirm('Eliminar este instrumento? Esta ação não pode ser desfeita.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn--perigo">Eliminar</button>
                            </form>
                        @else
                            @if($instrumento->stock > 0)
                                <form method="POST" action="{{ route('compras.store', $instrumento) }}" class="comprar">
                                    @csrf
                                    <select id="quantidade" name="quantidade" aria-label="Quantidade">
                                        @for($i = 1; $i <= min($instrumento->stock, 10); $i++)
                                            <option value="{{ $i }}" @selected((int) old('quantidade', 1) === $i)>{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <button type="submit" class="btn btn--latao">Comprar</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('favoritos.alternar', $instrumento) }}">
                                @csrf
                                <button type="submit" class="btn {{ $eFavorito ? 'btn--linha' : 'btn--escuro' }}">
                                    {{ $eFavorito ? 'Remover dos favoritos' : 'Guardar nos favoritos' }}
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
                @error('quantidade')<p class="erro" style="margin-top:.6rem">{{ $message }}</p>@enderror
            </div>
        </article>

        @include('partials.destaque')

        @if($relacionados->isNotEmpty())
            <section class="seccao">
                <div class="seccao__cabeca">
                    <h2>Mais em {{ $instrumento->categoria->nome }}</h2>
                    <a href="{{ route('categorias.show', $instrumento->categoria) }}" class="btn btn--linha btn--pequeno">Ver toda a categoria</a>
                </div>
                <div class="grelha">
                    @foreach($relacionados as $outro)
                        <x-cartao-instrumento :instrumento="$outro->setRelation('categoria', $instrumento->categoria)" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
