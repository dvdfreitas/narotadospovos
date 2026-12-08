<?php

use App\Models\Story;

use function Pest\Laravel\get;

// A base de dados vem migrada do RefreshDatabase que o tests/Pest.php
// aplica a tudo o que está em Feature.

// it('gives back successful response for home page', function() {
//     get(route('welcome'))->assertOK();    
// });

it('gives back successful response for stories page', function() {

    $recente = Story::create([
        'title'    => 'Chegou o novo poço a Catió',
        'subtitle' => 'Água potável para 300 famílias',
        'summary'  => 'O poço ficou pronto em Novembro.',
        'slug'     => 'novo-poco-catio',
        'date'     => '2026-03-01',
        'url'      => '2026/03/novo-poco-catio',
    ]);

    $antiga = Story::create([
        'title'   => 'Entrega de material escolar',
        'summary' => 'Cadernos e lápis para a Casa da Mamé.',
        'slug'    => 'material-escolar',
        'date'    => '2025-01-15',
        'url'     => '2025/01/material-escolar',
    ]);

    // A mais recente abre a página; a outra fica no cartão ao lado, que
    // mostra título e resumo, mas não o subtítulo.
    get(route('stories.index'))
        ->assertOK()
        ->assertSeeText('Notícias')
        ->assertSee($recente->title)
        ->assertSee($recente->subtitle)
        ->assertSee($antiga->title);
});

