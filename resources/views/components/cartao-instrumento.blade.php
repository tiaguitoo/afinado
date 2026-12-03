@props(['instrumento'])
<a href="{{ route('instrumentos.show', $instrumento) }}" class="cartao">
    <div class="cartao__imagem"><x-imagem-instrumento :instrumento="$instrumento" /></div>
    <div class="cartao__corpo">
        <span class="cartao__categoria">{{ $instrumento->categoria->nome }}</span>
        <span class="cartao__nome">{{ $instrumento->nome }}</span>
        <div class="cartao__rodape">
            <span class="preco">{{ $instrumento->preco_formatado }}</span>
            @if($instrumento->stock < 1)
                <span class="selo selo--esgotado">Esgotado</span>
            @else
                <span class="selo selo--{{ $instrumento->estado }}">{{ \App\Models\Instrumento::ESTADOS[$instrumento->estado] }}</span>
            @endif
        </div>
    </div>
</a>
