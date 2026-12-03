<x-layout titulo="Os meus favoritos">
    <div class="contentor">
        <section class="seccao">
            <div class="seccao__cabeca">
                <h1>Os meus favoritos</h1>
                <p>{{ $instrumentos->total() }} guardados</p>
            </div>

            @if($instrumentos->isEmpty())
                <div class="vazio">
                    <h3>Ainda não guardou nenhum instrumento</h3>
                    <p class="suave">Abra um instrumento e escolha “Guardar nos favoritos”.</p>
                    <a href="{{ route('instrumentos.index') }}" class="btn btn--escuro">Ver instrumentos</a>
                </div>
            @else
                <div class="grelha">
                    @foreach($instrumentos as $instrumento)
                        <x-cartao-instrumento :instrumento="$instrumento" />
                    @endforeach
                </div>
                {{ $instrumentos->links('pagination.loja') }}
            @endif
        </section>
    </div>
</x-layout>
