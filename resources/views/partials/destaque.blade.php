@if($destaque)
    <div class="faixa-destaque">
        <div class="faixa-destaque__imagem"><x-imagem-instrumento :instrumento="$destaque" /></div>
        <div class="faixa-destaque__texto">
            <small>Em destaque agora</small>
            <strong>{{ $destaque->nome }}</strong>
            <small>{{ $destaque->preco_formatado }}</small>
        </div>
        <a href="{{ route('instrumentos.show', $destaque) }}" class="btn btn--latao btn--pequeno">Ver instrumento</a>
    </div>
@endif
