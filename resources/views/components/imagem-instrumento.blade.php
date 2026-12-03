@props(['instrumento'])
@if($instrumento->imagem_url)
    <img src="{{ $instrumento->imagem_url }}" alt="{{ $instrumento->nome }}" loading="lazy">
@else
    <div class="imagem-vazia tom-{{ $instrumento->categoria?->tom ?? 0 }}" role="img" aria-label="{{ $instrumento->nome }}">
        <img class="ilustracao" src="{{ asset('img/instrumentos/' . ($instrumento->categoria?->ilustracao ?? 'generico') . '.svg') }}" alt="">
        <span class="marca-vazia">{{ $instrumento->marca }}</span>
    </div>
@endif
