<x-layout :titulo="$categoria->nome">
    <div class="contentor">
        <nav class="migalhas" aria-label="Localização">
            <a href="{{ route('categorias.index') }}">Categorias</a> / {{ $categoria->nome }}
        </nav>

        <section class="seccao" style="padding-top:1rem">
            <div class="seccao__cabeca">
                <div>
                    <h1>{{ $categoria->nome }}</h1>
                    @if($categoria->descricao)<p style="margin-top:.5rem">{{ $categoria->descricao }}</p>@endif
                </div>
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.categorias.edit', $categoria) }}" class="btn btn--linha btn--pequeno">Editar categoria</a>
                    @endif
                @endauth
            </div>

            @include('partials.destaque')

            @if($instrumentos->isEmpty())
                <div class="vazio" style="margin-top:1.5rem">
                    <p class="suave">Esta categoria ainda não tem instrumentos.</p>
                </div>
            @else
                <div class="grelha" style="margin-top:1.5rem">
                    @foreach($instrumentos as $instrumento)
                        <x-cartao-instrumento :instrumento="$instrumento" />
                    @endforeach
                </div>
                {{ $instrumentos->links('pagination.loja') }}
            @endif
        </section>
    </div>
</x-layout>
