<x-layout titulo="Entrar">
    <div class="contentor auth">
        <div class="painel">
            <h1>Entrar</h1>
            <p class="suave">Aceda à sua conta para guardar favoritos.</p>

            @if(session('status'))<div class="aviso aviso--ok">{{ session('status') }}</div>@endif

            <form method="POST" action="{{ route('login') }}" class="formulario" style="margin-top:1.2rem">
                @csrf
                <div class="campo">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    @error('email')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="password">Palavra-passe</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                    @error('password')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <label style="display:flex;gap:.5rem;align-items:center;font-weight:400">
                    <input type="checkbox" name="remember"> Manter sessão iniciada
                </label>
                <button type="submit" class="btn btn--escuro">Entrar</button>
                <p class="suave" style="margin:0">Ainda não tem conta? <a href="{{ route('register') }}"><strong>Criar conta</strong></a></p>
            </form>
        </div>
    </div>
</x-layout>
