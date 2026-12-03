@if ($paginator->hasPages())
    <nav class="paginacao" role="navigation" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span class="pag pag--off">Anterior</span>
        @else
            <a class="pag" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pag pag--off">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pag pag--atual" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pag" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pag" href="{{ $paginator->nextPageUrl() }}" rel="next">Seguinte</a>
        @else
            <span class="pag pag--off">Seguinte</span>
        @endif
    </nav>
@endif
