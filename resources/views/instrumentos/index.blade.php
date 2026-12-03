<x-layout titulo="Instrumentos">
    <div class="contentor">
        @include('partials.destaque')

        <section class="seccao">
            <div class="seccao__cabeca">
                <h1>Instrumentos</h1>
                <p>{{ $instrumentos->total() }} {{ $instrumentos->total() === 1 ? 'resultado' : 'resultados' }}</p>
            </div>

            <form method="GET" action="{{ route('instrumentos.index') }}" class="filtros">
                <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                <input type="hidden" name="ordem" value="{{ $ordem }}">

                <div class="filtros__linha">
                    <div class="campo">
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Pesquisar por nome, marca ou modelo" aria-label="Pesquisar instrumentos">
                    </div>
                    <select name="estado" aria-label="Estado" style="width:auto">
                        <option value="">Novo e usado</option>
                        @foreach(\App\Models\Instrumento::ESTADOS as $valor => $texto)
                            <option value="{{ $valor }}" @selected(request('estado') === $valor)>{{ $texto }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn--escuro">Pesquisar</button>
                    @if(request()->hasAny(['q', 'categoria', 'estado']) && (request('q') || request('categoria') || request('estado')))
                        <a href="{{ route('instrumentos.index') }}" class="btn btn--linha">Limpar</a>
                    @endif
                </div>

                <div class="filtros__linha">
                    <span class="rotulo-linha">Categoria</span>
                    <div class="chips">
                        <a class="chip @if(! request('categoria')) is-ativo @endif" href="{{ request()->fullUrlWithQuery(['categoria' => null, 'page' => null]) }}">Todas</a>
                        @foreach($categorias as $categoria)
                            <a class="chip @if((int) request('categoria') === $categoria->id) is-ativo @endif"
                               href="{{ request()->fullUrlWithQuery(['categoria' => $categoria->id, 'page' => null]) }}">{{ $categoria->nome }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="filtros__linha">
                    <span class="rotulo-linha">Ordenar</span>
                    <div class="chips">
                        @foreach(\App\Models\Instrumento::ORDENS as $chave => $dados)
                            <button type="submit" name="ordem" value="{{ $chave }}" class="chip @if($ordem === $chave) is-ativo @endif">{{ $dados[2] }}</button>
                        @endforeach
                    </div>
                </div>
            </form>

            @if($instrumentos->isEmpty())
                <div class="vazio">
                    <h3>Nenhum instrumento encontrado</h3>
                    <p class="suave">Experimente outra pesquisa ou retire alguns filtros.</p>
                    <a href="{{ route('instrumentos.index') }}" class="btn btn--escuro">Ver todos</a>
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
