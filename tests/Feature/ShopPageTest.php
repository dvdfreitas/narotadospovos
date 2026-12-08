<?php

use Livewire\Volt\Volt;
it('a página do bazar abre sem erros', function () {
    $product = \App\Models\Product::create(['name' => 'Cabaz', 'slug' => 'cabaz-x', 'unit' => 'un']);
    $product->variants()->create(['label' => '1 cabaz', 'quantity' => 1, 'price' => '25.00', 'is_active' => true]);

    $this->get('/bazar-solidario')
        ->assertOk()
        ->assertSee('Bazar Solidário')
        ->assertSee('Finalizar contributo')
        ->assertSee('Alterar seleção')
        // O formulário vive no mesmo painel do resumo, sem passo intermédio.
        ->assertSee('Telemóvel MB Way')
        ->assertSee('Para o recibo');
});

it('a morada antiga /loja-solidaria leva ao bazar', function () {
    $this->get('/loja-solidaria')->assertRedirect('/bazar-solidario')->assertStatus(301);
});

/**
 * O x-data do bazar tem um objecto JavaScript de muitas linhas dentro de um
 * atributo HTML delimitado por aspas duplas. Uma aspa dupla solta lá dentro —
 * num comentário, numa mensagem — fecha o atributo a meio, e o browser
 * despeja o resto do JavaScript na página como texto à vista de todos.
 *
 * Aconteceu uma vez, por causa de "Pagar 0,00 €" escrito num comentário.
 *
 * Com produtos de propósito: a purchase-bar e o diálogo da compra vivem
 * dentro de um @if ($this->products->isNotEmpty()), e sem eles a maior parte
 * do JavaScript da página não chega a ser renderizada.
 */
it('não despeja o JavaScript do carrinho na página', function () {
    $product = \App\Models\Product::create(['name' => 'Cabaz alimentar', 'slug' => 'cabaz-a', 'unit' => 'un']);
    $product->variants()->create(['label' => 'Essencial', 'quantity' => 1, 'price' => '10.00', 'is_active' => true]);
    $product->variants()->create(['label' => 'Completo', 'quantity' => 1, 'price' => '20.00', 'is_active' => true]);

    $html = Volt::test('shop.index')->html();

    // A barra e o diálogo estão de facto na página que estamos a auditar.
    expect($html)->toContain('A sua seleção')->toContain('shop-selection');

    semCodigoAVazar($html);

    // E o atributo chega ao fim: o clearSelection é o último método do objecto.
    $doc = new DOMDocument();
    @$doc->loadHTML('<?xml encoding="UTF-8">' . $html);

    $seccao = collect(iterator_to_array($doc->getElementsByTagName('section')))
        ->first(fn (DOMElement $e) => $e->hasAttribute('x-data'));

    expect($seccao?->getAttribute('x-data'))->toContain('clearSelection');
});
