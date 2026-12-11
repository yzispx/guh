<!--
GUIA DE ESTUDO — API ARTIST / ALBUM
Projeto: Laravel 13 | MySQL: porta 3310 | Cliente HTTP: Postman

Este arquivo e uma folha de snippets. NAO execute este arquivo.
Copie cada trecho PHP para o arquivo indicado no titulo.
-->

<!--
1. CRIAR O PROJETO (ja feito)
No terminal, dentro da pasta vazia do projeto:
-->
<pre><code>composer create-project laravel/laravel .
php artisan --version</code></pre>

<!-- 2. CRIAR O BANCO NO MYSQL WORKBENCH (ja feito) -->
<pre><code>CREATE DATABASE music_api;</code></pre>

<!--
3. CONFIGURAR .env (ja feito)
Edite as linhas existentes. Use a senha local do MySQL no seu .env;
nao compartilhe nem coloque a senha real neste tutorial.
-->
<pre><code>DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3310
DB_DATABASE=music_api
DB_USERNAME=root
DB_PASSWORD=SUA_SENHA_LOCAL_DO_MYSQL</code></pre>

<!--
4. GERAR O MODEL E A MIGRATION DE ARTIST (ja feito)
-m cria migration, -f factory, -s seeder.
-->
<pre><code>php artisan make:model Artist -mfs</code></pre>

<!--
Arquivo: database/migrations/*_create_artists_table.php
O Laravel ja gerou a classe e os imports. Dentro de Schema::create:
-->
<?php
$table->id();
$table->string('name');
$table->timestamps();
?>

<!-- 5. GERAR MODEL E MIGRATION DE ALBUM (ja feito) -->
<pre><code>php artisan make:model Album -mfs</code></pre>

<!--
Arquivo: database/migrations/*_create_albums_table.php
Dentro de Schema::create:
-->
<?php
$table->id();
$table->string('title');
$table->foreignId('artist_id')->constrained();
$table->timestamps();
?>
<!-- constrained() cria a chave estrangeira de artist_id para artists.id. -->

<!--
6. RELACIONAMENTO 1:N
Arquivo: app/Models/Artist.php
Adicione o import junto aos outros imports e o metodo dentro da classe.
-->
<?php
use Illuminate\Database\Eloquent\Relations\HasMany;

public function albums(): HasMany
{
    return $this->hasMany(Album::class);
}
?>

<!--
Arquivo: app/Models/Album.php
Adicione o import junto aos outros imports. A propriedade fillable permite
que o Laravel preencha title com dados validados.
-->
<?php
use Illuminate\Database\Eloquent\Relations\BelongsTo;

protected $fillable = ['title'];

public function artist(): BelongsTo
{
    return $this->belongsTo(Artist::class);
}
?>

<!-- 7. APLICAR AS MIGRATIONS E CONFERIR STATUS (ja feito) -->
<pre><code>php artisan migrate
php artisan migrate:status</code></pre>

<!-- 8. HABILITAR AS ROTAS DE API NO LARAVEL 13 (ja feito) -->
<pre><code>php artisan install:api --no-interaction</code></pre>

<!--
9. ROTAS
Arquivo: routes/api.php
Use estes imports no topo e adicione as rotas. Nao coloque comandos de
terminal nem a tag de fechamento ?> dentro de routes/api.php.
-->
<?php
use App\Models\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/artists/{id}/albums', function (Request $request, int $id) {
    $data = $request->validate([
        'title' => ['required', 'string', 'max:255'],
    ]);

    $artist = Artist::findOrFail($id);
    $album = $artist->albums()->create($data);

    return response()->json($album, 201);
});

Route::get('/artists/{id}', function (int $id) {
    return Artist::with('albums')->findOrFail($id);
});
?>
<!--
O POST valida title, encontra o artista e cria pelo relacionamento;
o relacionamento preenche artist_id. O GET carrega o artista com albums.
-->

<!-- 10. CONFERIR ROTAS E INICIAR SERVIDOR -->
<pre><code>php artisan route:list --path=api
php artisan serve</code></pre>
<!-- Deixe o terminal do servidor aberto. Base local: http://127.0.0.1:8000 -->

<!--
11. CRIAR ARTISTA DE TESTE NO WORKBENCH (rode uma vez)
-->
<pre><code>INSERT INTO artists (name, created_at, updated_at)
VALUES ('Artista Teste', NOW(), NOW());</code></pre>

<!-- 12. TESTAR O POST NO POSTMAN -->
<pre><code>Method: POST
URL: http://127.0.0.1:8000/api/artists/1/albums
Body > raw > JSON:
{
  "title": "Album de Teste"
}</code></pre>
<!-- Esperado: JSON do album criado, com id, title, artist_id e timestamps. -->

<!-- 13. TESTAR O GET NO POSTMAN -->
<pre><code>Method: GET
URL: http://127.0.0.1:8000/api/artists/1</code></pre>
<!-- Esperado: JSON do artista contendo "albums" com o album cadastrado. -->

<!-- 14. COMPROVAR OS DADOS NO MYSQL WORKBENCH -->
<pre><code>SELECT artists.id, artists.name, albums.id, albums.title, albums.artist_id
FROM artists
JOIN albums ON albums.artist_id = artists.id;</code></pre>

<!--
RESUMO PARA EXPLICAR NA PROVA
- Artist::albums() e hasMany: um artista pode ter varios albums.
- Album::artist() e belongsTo: cada album pertence a um artista.
- albums.artist_id guarda o id do artista.
- O POST salva usando $artist->albums()->create(...).
- O GET usa Artist::with('albums') para carregar o relacionamento no JSON.
- Postman envia as requisicoes; Workbench mostra os registros salvos.
-->
