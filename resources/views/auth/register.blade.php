<x-layout titulo="Criar conta">
    <div class="contentor auth">
        <div class="painel">
            <h1>Criar conta</h1>
            <p class="suave">Guarde os instrumentos de que mais gosta.</p>

            <form method="POST" action="{{ route('register') }}" class="formulario" style="margin-top:1.2rem">
                @csrf
                <div class="campo">
                    <label for="name">Nome</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                    @error('name')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                    @error('email')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="password">Palavra-passe</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                    <p class="ajuda">Pelo menos 8 caracteres.</p>
                    @error('password')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="password_confirmation">Repetir palavra-passe</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn--escuro">Criar conta</button>
                <p class="suave" style="margin:0">Já tem conta? <a href="{{ route('login') }}"><strong>Entrar</strong></a></p>
            </form>
        </div>
    </div>
</x-layout>
