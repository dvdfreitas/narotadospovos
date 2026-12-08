<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "uses()" function to bind a different classes or traits.
|
*/

uses(
    Tests\TestCase::class,
    Illuminate\Foundation\Testing\RefreshDatabase::class,
)->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

/**
 * O texto que a página mostra, lido como o browser o lê.
 *
 * DOMDocument e não strip_tags: um atributo cortado a meio — uma aspa dupla
 * solta dentro de um x-data, por exemplo — despeja o resto do JavaScript na
 * página como texto, e o strip_tags é tolerante o suficiente para engolir o
 * elemento mal formado e dizer que está tudo bem. Só um parser a sério o vê.
 *
 * Vive aqui porque mais de um ficheiro de teste precisa dela, e em Pest as
 * funções dos ficheiros de teste são globais e colidiriam.
 */
function textoVisivel(string $html): string
{
    $doc = new DOMDocument();
    @$doc->loadHTML('<?xml encoding="UTF-8">' . $html);

    return preg_replace('/\s+/u', ' ', $doc->textContent);
}

/**
 * Nomes que só existem dentro de código — objectos Alpine, expressões
 * Livewire, PHP dos blocos @php. Nenhum deles é texto de uma página.
 */
function semCodigoAVazar(string $html): void
{
    $texto = textoVisivel($html);

    foreach ([
        'variantId', 'cartOverflow', 'localStorage', '$refs', '$dispatch',
        '$wire', 'function (', 'finally', 'Payment::STATUS', 'match (',
    ] as $sinal) {
        expect($texto)->not->toContain($sinal);
    }
}
