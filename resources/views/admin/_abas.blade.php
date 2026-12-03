<div class="abas">
    <a href="{{ route('admin.instrumentos.index') }}" class="chip @if($ativa === 'instrumentos') is-ativo @endif">Instrumentos</a>
    <a href="{{ route('admin.categorias.index') }}" class="chip @if($ativa === 'categorias') is-ativo @endif">Categorias</a>
    <a href="{{ route('admin.vendas.index') }}" class="chip @if($ativa === 'vendas') is-ativo @endif">Vendas</a>
</div>
