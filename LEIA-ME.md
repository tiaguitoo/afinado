# Afinado — loja de instrumentos musicais (Laravel)

Projeto da UC Aplicações Centradas em Redes. Laravel 11/12 + Breeze (Blade) + MySQL.

## Instalar em local (Windows/Mac/Linux)

Precisa de PHP 8.2+, Composer, Node 18+ e MySQL (XAMPP, Laragon, etc.).

1. Criar uma base de dados vazia chamada `afinado`.
2. Na pasta deste zip: `bash setup.sh afinado-app` (no Windows, usar Git Bash). Faz `composer create-project`, instala o Breeze e copia estes ficheiros por cima.
3. Entrar na pasta `afinado-app`, juntar o conteúdo de `env.afinado.txt` ao `.env` e correr:

```
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

## Utilizadores de teste
| Tipo | Email | Palavra-passe |
|---|---|---|
| Administrador | admin@afinado.test | admin1234 |
| Cliente | cliente@afinado.test | cliente1234 |

Os instrumentos de demonstração vêm sem imagem (aparece um cartão colorido com a marca). Entre como admin, abra **Gerir instrumentos → Editar** e carregue as fotos reais.

## Onde está cada requisito
| Requisito do enunciado | Onde |
|---|---|
| 2 modelos + relação 1:N | `Categoria` e `Instrumento` (`app/Models`), FK na migration `…_create_instrumentos_table.php`, `hasMany` / `belongsTo` |
| Campo de imagem (url) | `instrumentos.imagem_url`, upload em `app/Services/ImagemService.php` (Cloudinary) |
| CRUD dos 2 modelos | `app/Http/Controllers/Admin/*` + `resources/views/admin/*` |
| Listas e detalhes públicos | `InstrumentoController`, `CategoriaController` + `resources/views/instrumentos`, `categorias` |
| 1:N visível | Detalhe da categoria lista os instrumentos; detalhe do instrumento mostra a categoria e “Mais em…” |
| Validação + mensagens | `app/Http/Requests/*Request.php`, `lang/pt` |
| Autenticação (Breeze) | login/registo em `resources/views/auth` |
| guest / auth / admin | rotas em `routes/web.php`, middleware `ApenasAdmin`, botões condicionais nas views |
| Pesquisa + ordenação por botões | `InstrumentoController@index` + `instrumentos/index.blade.php` |
| Destaque aleatório | Home e `AppServiceProvider` (View Composer do `partials/destaque`) |
| Contactos + email | `ContactoController`, `contactos.blade.php` |
| Layout comum | `components/layout.blade.php` |
| Paginação / Responsive | `pagination/loja.blade.php`, `public/css/afinado.css` |

## Deploy
1. **GitHub:** `git init`, commit e push do projeto (o `.env` não vai).
2. **Aiven:** criar o serviço MySQL, copiar host, porta, utilizador, palavra-passe e descarregar o `ca.pem` para a raiz do projeto (é um certificado público, pode ir para o GitHub).
3. **Cloudinary:** copiar a `API environment variable` (`cloudinary://…`) para `CLOUDINARY_URL`.
4. **Render:** New → Web Service → repositório → *Runtime: Docker*. Variáveis de ambiente:
   `APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` (gerar com `php artisan key:generate --show`), `APP_URL`, `APP_LOCALE=pt`, `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `MYSQL_ATTR_SSL_CA=/var/www/html/ca.pem`, `CLOUDINARY_URL`, `SESSION_DRIVER=file`, `LOG_CHANNEL=stderr`.
5. No primeiro deploy juntar `RUN_SEED=true` (cria utilizadores e instrumentos de demonstração). Depois do deploy, remover essa variável.
