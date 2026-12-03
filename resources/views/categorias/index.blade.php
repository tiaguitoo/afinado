<x-layout titulo="Categorias">
    <div class="contentor">
        <section class="seccao">
            <div class="seccao__cabeca"><h1>Categorias</h1></div>
            <div class="tiles">
                @foreach($categorias as $categoria)
                    <a href="{{ route('categorias.show', $categoria) }}" class="tile tom-{{ $categoria->tom }}">
                        <h3>{{ $categoria->nome }}</h3>
                        <span>{{ $categoria->instrumentos_count }} {{ $categoria->instrumentos_count === 1 ? 'instrumento' : 'instrumentos' }}</span>
                    </a>
                @endforeach
            </div>
            @if($categorias->isEmpty())
                <div class="vazio"><p class="suave">Ainda não há categorias.</p></div>
            @endif
        </section>
    </div>
</x-layout>
