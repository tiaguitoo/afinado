<x-layout titulo="Instrumentos musicais">
    <div class="contentor">
        <section class="hero">
            <div>
                <h1>Instrumentos para tocar desde hoje.</h1>
                <p>Guitarras, teclas, percussão, sopros e cordas, novos e usados.</p>
                <div class="hero__botoes">
                    <a class="btn btn--latao" href="{{ route('instrumentos.index') }}">Ver instrumentos</a>
                    <a class="btn btn--linha" href="{{ route('categorias.index') }}">Explorar categorias</a>
                </div>
            </div>

            @if($destaque)
                <div class="destaque">
                    <div class="disco">
                        <div class="disco__rotulo"><x-imagem-instrumento :instrumento="$destaque" /></div>
                    </div>
                    <div class="destaque__info">
                        <p class="suave" style="margin:0">Em destaque</p>
                        <h3>{{ $destaque->nome }}</h3>
                        <p>{{ $destaque->categoria->nome }}</p>
                        <a class="btn btn--escuro btn--pequeno" href="{{ route('instrumentos.show', $destaque) }}">Ver por {{ $destaque->preco_formatado }}</a>
                    </div>
                </div>
            @endif
        </section>

        <section class="seccao" style="padding-top:1rem">
            <div class="seccao__cabeca"><h2>Categorias</h2></div>
            <div class="tiles">
                @foreach($categorias as $categoria)
                    <a href="{{ route('categorias.show', $categoria) }}" class="tile tom-{{ $categoria->tom }}">
                        <h3>{{ $categoria->nome }}</h3>
                        <span>{{ $categoria->instrumentos_count }} {{ $categoria->instrumentos_count === 1 ? 'instrumento' : 'instrumentos' }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        @if($sugestoes->isNotEmpty())
            <section class="seccao">
                <div class="seccao__cabeca">
                    <h2>Sugestões para hoje</h2>
                    <p>Mudam a cada visita.</p>
                </div>
                <div class="grelha">
                    @foreach($sugestoes as $instrumento)
                        <x-cartao-instrumento :instrumento="$instrumento" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
