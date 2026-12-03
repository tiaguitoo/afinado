<x-layout titulo="Contactos">
    <div class="contentor">
        <section class="seccao" style="padding-bottom:0"><h1>Contactos</h1></section>

        <div class="contactos">
            <div>
                <dl style="margin:0">
                    <dt>Loja</dt>
                    <dd>Rua da Carreira, 100<br>9000-000 Funchal, Madeira</dd>
                    <dt>Horário</dt>
                    <dd>Segunda a sábado, 10h–19h</dd>
                    <dt>Telefone</dt>
                    <dd>+351 291 000 000</dd>
                    <dt>Email</dt>
                    <dd>geral@afinado.test</dd>
                </dl>
            </div>

            <form method="POST" action="{{ route('contactos.enviar') }}" class="painel formulario">
                @csrf
                <div class="formulario__duas">
                    <div class="campo">
                        <label for="nome">Nome</label>
                        <input id="nome" type="text" name="nome" value="{{ old('nome') }}" required>
                        @error('nome')<p class="erro">{{ $message }}</p>@enderror
                    </div>
                    <div class="campo">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<p class="erro">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="campo">
                    <label for="assunto">Assunto</label>
                    <input id="assunto" type="text" name="assunto" value="{{ old('assunto') }}" required>
                    @error('assunto')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <div class="campo">
                    <label for="mensagem">Mensagem</label>
                    <textarea id="mensagem" name="mensagem" required>{{ old('mensagem') }}</textarea>
                    @error('mensagem')<p class="erro">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn btn--escuro">Enviar mensagem</button>
            </form>
        </div>
    </div>
</x-layout>
