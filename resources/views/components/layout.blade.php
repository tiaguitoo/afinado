@props(['titulo' => null, 'descricao' => null, 'vite' => false])
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $titulo ? $titulo . ' — ' : '' }}Afinado</title>
    <meta name="description" content="{{ $descricao ?? 'Instrumentos musicais novos e usados no Funchal: guitarras, teclas, percussão, sopros e cordas.' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @if($vite)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <link rel="stylesheet" href="{{ asset('css/afinado.css') }}">
</head>
<body>
<a class="saltar" href="#conteudo">Saltar para o conteúdo</a>

<header class="topo">
    <div class="contentor topo__linha">
        <a href="{{ route('home') }}" class="logo"><span class="logo__disco" aria-hidden="true"></span>Afinado</a>

        <nav class="nav" aria-label="Principal">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Início</a>
            <a href="{{ route('instrumentos.index') }}" @if(request()->routeIs('instrumentos.*')) aria-current="page" @endif>Instrumentos</a>
            <a href="{{ route('categorias.index') }}" @if(request()->routeIs('categorias.*')) aria-current="page" @endif>Categorias</a>
            <a href="{{ route('contactos') }}" @if(request()->routeIs('contactos')) aria-current="page" @endif>Contactos</a>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.instrumentos.index') }}" @if(request()->routeIs('admin.*')) aria-current="page" @endif>Administração</a>
                @endif
            @endauth
        </nav>

        <div class="conta">
            @auth
                <details>
                    <summary>{{ auth()->user()->name }}@if(auth()->user()->is_admin)<span class="etiqueta-admin">Admin</span>@endif</summary>
                    <div class="conta__menu">
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.instrumentos.index') }}">Gerir instrumentos</a>
                            <a href="{{ route('admin.categorias.index') }}">Gerir categorias</a>
                            <a href="{{ route('admin.vendas.index') }}">Ver vendas</a>
                        @else
                            <a href="{{ route('compras.index') }}">As minhas compras</a>
                            <a href="{{ route('favoritos.index') }}">Os meus favoritos</a>
                        @endif
                        <a href="{{ route('profile.edit') }}">Perfil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Terminar sessão</button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}" class="btn btn--latao btn--pequeno">Entrar</a>
                <a href="{{ route('register') }}" class="btn btn--topo btn--pequeno">Criar conta</a>
            @endauth
        </div>
    </div>
</header>

<main id="conteudo">
    @if(session('sucesso') || session('erro'))
        <div class="contentor">
            @if(session('sucesso'))<div class="aviso aviso--ok" role="status">{{ session('sucesso') }}</div>@endif
            @if(session('erro'))<div class="aviso aviso--erro" role="alert">{{ session('erro') }}</div>@endif
        </div>
    @endif

    {{ $slot }}
</main>

<footer class="rodape">
    <div class="contentor">
        <div class="rodape__grelha">
            <div>
                <h3>Afinado</h3>
                <p>Instrumentos musicais novos e usados, para quem começa e para quem já toca.</p>
            </div>
            <div>
                <h3>Loja</h3>
                <ul>
                    <li><a href="{{ route('instrumentos.index') }}">Todos os instrumentos</a></li>
                    <li><a href="{{ route('categorias.index') }}">Categorias</a></li>
                    <li><a href="{{ route('contactos') }}">Contactos</a></li>
                </ul>
            </div>
            <div>
                <h3>Visite-nos</h3>
                <p>Rua da Carreira, Funchal<br>Seg a sáb, 10h–19h</p>
            </div>
        </div>
        <div class="rodape__fim">Projeto académico — Aplicações Centradas em Redes, CTeSP TPSI. Dados de demonstração.</div>
    </div>
</footer>
</body>
</html>
