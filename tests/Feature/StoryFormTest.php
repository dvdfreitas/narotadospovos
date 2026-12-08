<?php

use App\Models\Story;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('publica uma notícia escrita no formulário e leva o leitor até ela', function () {
    actingAs(User::factory()->create());

    post('/stories', [
        'title'   => 'Chegou o contentor a Catió',
        'summary' => "O contentor chegou em Abril.\n\nTrazia material escolar e bens essenciais.",
        'date'    => '2026-04-12',
    ])->assertRedirect('stories');

    $story = Story::firstWhere('slug', 'chegou-o-contentor-a-catio');

    // Sem url, o link vai para a página genérica, que desenha a notícia a
    // partir da base de dados — antes dava /noticias/ e não existia.
    expect($story->url)->toBeNull()
        ->and($story->link())->toBe(route('stories.show', $story));

    get($story->link())
        ->assertOk()
        ->assertSeeText('Chegou o contentor a Catió')
        ->assertSeeText('O contentor chegou em Abril.')
        ->assertSeeText('Trazia material escolar e bens essenciais.')
        ->assertSeeText('12 abr 2026');
});

it('respeita o url quando a notícia tem página própria', function () {
    actingAs(User::factory()->create());

    post('/stories', [
        'title'   => 'Revista MUT',
        'summary' => 'Saiu a revista.',
        'date'    => '2025-01-20',
        'url'     => '2025/01/revista_mut',
    ])->assertRedirect('stories');

    $story = Story::firstWhere('slug', 'revista-mut');

    expect($story->url)->toBe('2025/01/revista_mut')
        ->and($story->link())->toBe('/noticias/2025/01/revista_mut');
});

it('não mostra o botão de editar a quem não tem sessão', function () {
    $story = Story::create([
        'title'   => 'Entrega de material escolar',
        'summary' => 'Cadernos e lápis.',
        'slug'    => 'material-escolar',
        'date'    => '2025-01-15',
    ]);

    get(route('stories.show', $story))->assertOk()->assertDontSee('Editar');

    actingAs(User::factory()->create())
        ->get(route('stories.show', $story))->assertOk()->assertSee('Editar');
});

it('grava a imagem onde o site a vai buscar', function () {
    actingAs(User::factory()->create());

    post('/stories', [
        'title'   => 'Caminhada com a Rota',
        'summary' => 'Andámos 12 km.',
        'date'    => '2026-05-03',
        'image'   => \Illuminate\Http\UploadedFile::fake()->image('foto.jpg', 800, 600),
    ])->assertRedirect('stories');

    $story = Story::firstWhere('slug', 'caminhada-com-a-rota');

    // A coluna guarda ano/mês/ficheiro, e o imageUrl() serve de /stories.
    // Antes gravava em public/images e guardava só o nome: dava 404.
    expect($story->image)->toStartWith('2026/05/')
        ->and($story->imageUrl())->toBe('/stories/' . $story->image)
        ->and(file_exists(public_path('stories/' . $story->image)))->toBeTrue();

    // Não deixar lixo na pasta do site a cada corrida dos testes:
    // o ficheiro e, se ficou vazia, a pasta do mês.
    unlink(public_path('stories/' . $story->image));
    @rmdir(public_path('stories/2026/05'));
});
