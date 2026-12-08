<?php

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Volt\Volt;

function cabaz(string $price = '25.00', bool $active = true): ProductVariant
{
    $product = Product::create([
        'name' => 'Cabaz solidário',
        'slug' => 'cabaz-' . fake()->unique()->numberBetween(1, 99999),
        'unit' => 'un',
    ]);

    return $product->variants()->create([
        'label'     => '1 cabaz',
        'quantity'  => 1,
        'price'     => $price,
        'is_active' => $active,
    ]);
}

it('repreça a selecção a partir da base de dados', function () {
    $variant = cabaz('25.00');

    Volt::test('shop.index')
        ->call('startCheckout', [
            // O browser diz que custa 1 cêntimo. A base de dados discorda.
            ['variantId' => $variant->id, 'quantity' => 2, 'unitPrice' => '0.01'],
        ])
        ->assertSet('lines.0.unit_price', '25.00')
        ->assertSet('lines.0.quantity', 2)
        ->assertSet('lines.0.product_name', 'Cabaz solidário');
});

it('ignora variantes que não existem', function () {
    Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => 999999, 'quantity' => 1]])
        ->assertSet('lines', []);
});

it('ignora variantes desactivadas', function () {
    $variant = cabaz('25.00', active: false);

    Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 1]])
        ->assertSet('lines', []);
});

it('limita a quantidade entre 1 e 99', function () {
    $variant = cabaz();

    Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 5000]])
        ->assertSet('lines.0.quantity', 99);

    Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => -3]])
        ->assertSet('lines.0.quantity', 1);
});

it('cria a encomenda com as linhas e pede o pagamento', function () {
    Http::fake(['api.ifthenpay.com/*' => Http::response([
        'Status' => '000', 'Message' => 'Success', 'RequestId' => 'REQ-LOJA',
    ])]);

    $variant = cabaz('25.00');

    Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 2]])
        ->set('buyer_name', 'David Freitas')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('tax_number', '')
        ->set('is_anonymous', true)
        ->set('terms', true)
        ->call('placeOrder')
        ->assertHasNoErrors()
        ->assertSet('step', 2);

    $order = Order::first();

    expect($order->total)->toBe('50.00')
        ->and($order->is_anonymous)->toBeTrue()
        ->and($order->tax_number)->toBeNull()
        ->and($order->terms_accepted_at)->not->toBeNull()
        ->and($order->items)->toHaveCount(1)
        ->and($order->items->first()->unit_price)->toBe('25.00')
        ->and($order->payments->first()->status)->toBe(Payment::STATUS_REQUESTED)
        ->and($order->payments->first()->amount)->toBe('50.00');

    // O valor pedido à ifthenpay tem de ser exactamente o mesmo texto.
    Http::assertSent(fn ($request) => $request['amount'] === '50.00');
});

it('exige telemóvel válido e aceitação dos termos', function () {
    $variant = cabaz();

    Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 1]])
        ->set('buyer_name', 'David')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '210000000')
        ->set('terms', false)
        ->call('placeOrder')
        ->assertHasErrors(['buyer_phone', 'terms'])
        ->assertSet('step', 1);

    expect(Order::count())->toBe(0);
});

it('mostra cada desfecho com a sua mensagem', function () {
    Http::fake(['api.ifthenpay.com/*' => Http::response([
        'Status' => '000', 'Message' => 'Success', 'RequestId' => 'REQ-FIM',
    ])]);

    $variant = cabaz('25.00');

    $component = Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 1]])
        ->set('buyer_name', 'David')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder')
        ->assertSet('step', 2)
        ->assertSee('Confirme no seu telemóvel')
        ->assertSee('935566333');

    $payment = Payment::first();

    // Pago
    $payment->markAsPaid();
    $component->call('checkPayment')
        ->assertSet('step', 3)
        ->assertSee('Obrigado pelo seu contributo')
        ->assertSee(Order::first()->access_code);
});

it('convida a repetir quando expira, mas nunca quando é desconhecido', function () {
    Http::fake(['api.ifthenpay.com/*' => Http::response([
        'Status' => '000', 'Message' => 'Success', 'RequestId' => 'REQ-EXP',
    ])]);

    $variant = cabaz('25.00');

    $abrir = fn () => Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 1]])
        ->set('buyer_name', 'David')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder');

    $c = $abrir();
    Payment::first()->markAsExpired();
    $c->call('checkPayment')->assertSee('O pedido expirou')->assertSee('Tentar de novo');

    Payment::query()->delete();
    Order::query()->delete();

    // Em unknown a ligação caiu e nunca soubemos o RequestId. O placeOrder
    // salta directo ao resultado — não há telemóvel a tocar por que esperar.
    Http::fake(fn () => throw new \Illuminate\Http\Client\ConnectionException('timeout'));

    $abrir()
        ->assertSet('step', 3)
        ->assertSee('Estamos a confirmar')
        ->assertDontSee('Tentar de novo');

    expect(Payment::first()->status)->toBe(Payment::STATUS_UNKNOWN);
});

it('oferece repetir sempre que há certeza de que nada foi cobrado', function () {
    Http::fake(['api.ifthenpay.com/*' => Http::response([
        'Status' => '000', 'Message' => 'Success', 'RequestId' => 'REQ-R',
    ])]);

    $variant = cabaz('25.00');

    $abrir = fn () => Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 1]])
        ->set('buyer_name', 'David')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder');

    // Nestes três sabemos que nada foi cobrado.
    foreach (['markAsRejected', 'markAsExpired'] as $transicao) {
        $c = $abrir();
        Payment::latest('id')->first()->$transicao();
        $c->call('checkPayment')->assertSee('Tentar de novo');
    }

});

it('oferece repetir quando a ifthenpay recusa criar o pedido', function () {
    // Teste à parte porque Http::fake() chamado segunda vez não substitui o
    // primeiro: os stubs acumulam e o primeiro continua a responder.
    Http::fake(['api.ifthenpay.com/*' => Http::response(['Status' => '999', 'Message' => 'Error'])]);

    $variant = cabaz('25.00');

    Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 1]])
        ->set('buyer_name', 'David')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder')
        ->assertSet('step', 3)
        ->assertSee('Não foi possível iniciar o pagamento')
        ->assertSee('Tentar de novo');

    expect(Payment::first()->status)->toBe(Payment::STATUS_FAILED);
});

it('limpa o carrinho só quando o pagamento se concretiza', function () {
    Http::fake(['api.ifthenpay.com/*' => Http::response([
        'Status' => '000', 'Message' => 'Success', 'RequestId' => 'REQ-C',
    ])]);

    $variant = cabaz('25.00');

    $abrir = fn () => Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 1]])
        ->set('buyer_name', 'David')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder');

    $pago = $abrir();
    Payment::latest('id')->first()->markAsPaid();
    $pago->call('checkPayment')->assertDispatched('contribution-paid');

    // Recusado mantém a selecção: senão o "Tentar de novo" levava a um
    // carrinho vazio e obrigava a escolher tudo outra vez.
    $recusado = $abrir();
    Payment::latest('id')->first()->markAsRejected();
    $recusado->call('checkPayment')->assertNotDispatched('contribution-paid');
});

/**
 * Faz uma encomenda com o telemóvel a tocar (requested) e devolve o
 * componente, para cada teste decidir o que acontece ao pagamento.
 */
function compraPendente(ProductVariant $variant)
{
    Http::fake(['api.ifthenpay.com/*' => Http::response([
        'Status' => '000', 'Message' => 'Success', 'RequestId' => 'REQ-NOVA',
    ])]);

    return Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $variant->id, 'quantity' => 1]])
        ->set('buyer_name', 'David Freitas')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder')
        ->assertSet('step', 2);
}

it('recomeça com o carrinho novo depois de um pagamento recusado', function () {
    $cabaz = cabaz('25.00');
    $outro = cabaz('10.00');

    $component = compraPendente($cabaz);
    Payment::first()->markAsRejected();

    $component
        ->call('startCheckout', [['variantId' => $outro->id, 'quantity' => 3]])
        ->assertSet('step', 1)
        ->assertSet('paymentId', null)
        ->assertSet('lines.0.variant_id', $outro->id)
        ->assertSet('lines.0.quantity', 3)
        // Quem tenta de novo não tem de voltar a escrever os dados.
        ->assertSet('buyer_name', 'David Freitas')
        ->assertDontSee('Pagamento recusado');
});

it('recomeça também depois de um pagamento concluído', function () {
    $cabaz = cabaz('25.00');

    $component = compraPendente($cabaz);
    Payment::first()->markAsPaid();

    $component
        ->call('startCheckout', [['variantId' => $cabaz->id, 'quantity' => 1]])
        ->assertSet('step', 1)
        ->assertSet('paymentId', null);
});

it('não recomeça enquanto o telemóvel ainda pode aprovar', function () {
    $cabaz = cabaz('25.00');

    $component = compraPendente($cabaz);

    $component
        ->call('startCheckout', [['variantId' => $cabaz->id, 'quantity' => 2]])
        ->assertSet('step', 2)
        ->assertNotSet('paymentId', null);
});

it('não recomeça quando não se sabe se foi pago', function () {
    $cabaz = cabaz('25.00');

    $component = compraPendente($cabaz);
    Payment::first()->markAsUnknown();

    $component
        ->call('startCheckout', [['variantId' => $cabaz->id, 'quantity' => 2]])
        ->assertNotSet('paymentId', null)
        ->assertNotSet('step', 1);
});

/**
 * "Confirme no seu telemóvel. O pedido expira em 4 minutos" era dito para
 * sempre: passados os 4 minutos já não há nada para confirmar, e o ecrã
 * continuava a pedi-lo à espera de um desfecho que a ifthenpay não deu.
 */
it('o ecrã de espera desiste quando os 4 minutos passam', function () {
    $cabaz = cabaz('25.00');

    // Um único fake: fakes acumulados resolvem-se pelo primeiro que casa, e
    // o do arranque abafaria o da consulta.
    //
    // A consulta responde um código que não sabemos ler, que é o caso em que
    // o pagamento fica em requested e nenhum desfecho chega.
    Http::fake(function (\Illuminate\Http\Client\Request $request) {
        return str_contains($request->url(), '/mbway/status')
            ? Http::response(['Status' => '777', 'Message' => 'código que não conhecemos'])
            : Http::response(['Status' => '000', 'Message' => 'Success', 'RequestId' => 'REQ-P']);
    });

    $component = Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $cabaz->id, 'quantity' => 1]])
        ->set('buyer_name', 'David Freitas')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder')
        ->assertSet('step', 2);

    // Dentro dos 4 minutos continua a pedir a confirmação, que é verdade.
    $this->travel(2)->minutes();
    Cache::flush();

    $component->call('checkPayment')
        ->assertSet('step', 2)
        ->assertSee('Confirme no seu telemóvel');

    // Passados os 4, deixa de o pedir e diz o que sabe: que não sabe.
    $this->travel(3)->minutes();
    Cache::flush();

    $component->call('checkPayment')
        ->assertSet('step', 3)
        ->assertSee('Estamos a confirmar')
        ->assertDontSee('Confirme no seu telemóvel')
        // Sem botão de repetir: continuamos sem saber se foi pago.
        ->assertDontSee('Tentar de novo');

    // E o pagamento continua onde estava — o ecrã desistiu, não inventou.
    expect(Payment::first()->status)->toBe(Payment::STATUS_REQUESTED);
});

/**
 * O ecrã de espera é o pior sítio para rebentar: a pessoa está com o telemóvel
 * na mão a aprovar o pagamento. Se a ifthenpay não responder à consulta, o
 * estado continua a ser o que ela está a ler, e o poll seguinte pergunta
 * outra vez.
 */
it('o ecrã de espera aguenta a ifthenpay em baixo', function () {
    $cabaz = cabaz('25.00');

    // Um único fake para os dois endereços: o pedido de pagamento corre
    // sempre bem, e é a consulta de estado que vamos pôr em baixo e levantar.
    $estadoEmBaixo = true;

    Http::fake(function (\Illuminate\Http\Client\Request $request) use (&$estadoEmBaixo) {
        if (! str_contains($request->url(), '/mbway/status')) {
            return Http::response(['Status' => '000', 'Message' => 'Success', 'RequestId' => 'REQ-R']);
        }

        if ($estadoEmBaixo) {
            throw new \Illuminate\Http\Client\ConnectionException('timeout');
        }

        return Http::response(['Status' => '000', 'Message' => 'Success']);
    });

    $component = Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => $cabaz->id, 'quantity' => 1]])
        ->set('buyer_name', 'David Freitas')
        ->set('buyer_email', 'david@exemplo.pt')
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder')
        ->assertSet('step', 2);

    // A consulta falha, e o ecrã fica exactamente onde a pessoa o deixou.
    $component->call('checkPayment')->assertSet('step', 2);

    expect(Payment::first()->status)->toBe(Payment::STATUS_REQUESTED);

    // Eles voltam, e o poll seguinte resolve. O Cache::flush faz as vezes dos
    // 10 segundos que o checkPayment exige entre consultas.
    $estadoEmBaixo = false;
    Cache::flush();

    $component->call('checkPayment')->assertSet('step', 3);

    expect(Payment::first()->status)->toBe(Payment::STATUS_PAID);
});

/**
 * Duas cobranças para a mesma escolha é o pior desfecho possível, e o botão
 * desactivado pelo wire:loading não o impede: qualquer método público do
 * Livewire pode ser chamado directamente do browser.
 */
it('não volta a cobrar enquanto o pagamento não terminou', function () {
    $cabaz = cabaz('25.00');

    $component = compraPendente($cabaz);

    $component->call('placeOrder')->assertSet('step', 2);

    expect(Payment::count())->toBe(1);
    expect(Order::count())->toBe(1);

    // Em unknown também não: o pedido pode existir e ter sido aprovado.
    Payment::first()->markAsUnknown();

    $component->call('placeOrder')->assertSet('step', 3);

    expect(Payment::count())->toBe(1);
    expect(Order::count())->toBe(1);
});

/**
 * O valor que o ecrã anuncia, tal como a pessoa o lê.
 *
 * Lido do texto e não do estado, porque é no texto que o erro aparecia: o
 * pagamento gravado estava certo e o ecrã mostrava o total do carrinho.
 */
function valorAnunciado(string $html, string $frase): ?string
{
    $texto = preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($html)));

    return preg_match('/' . preg_quote($frase, '/') . ' ([\d\s.,]+?) €/u', $texto, $achado)
        ? $achado[1]
        : null;
}

/**
 * O que o telemóvel pede e o que o ecrã diz têm de ser o mesmo número.
 *
 * O carrinho muda sempre que a pessoa mexe nas quantidades; o que foi pedido
 * à ifthenpay está gravado em payments.amount e não volta a mudar. Enquanto
 * os ecrãs de espera e de resultado liam o carrinho, fechar o modal, mudar a
 * quantidade e voltar a clicar em "Comprar seleção" fazia o ecrã anunciar
 * 100,00 € para uma cobrança de 25,00 €.
 */
it('anuncia o valor do pagamento e nunca o do carrinho', function () {
    $cabaz = cabaz('25.00');

    $component = compraPendente($cabaz);

    // A pessoa fecha o modal, muda a quantidade e volta a clicar em
    // "Comprar seleção". A compra que já está no telemóvel não se mexe.
    $component->call('startCheckout', [['variantId' => $cabaz->id, 'quantity' => 4]]);

    expect(Payment::count())->toBe(1);
    expect(Payment::first()->amount)->toBe('25.00');
    $component->assertSet('lines.0.quantity', 1);

    // O ecrã de espera diz o que o telemóvel está a pedir.
    expect(valorAnunciado($component->html(), 'Enviámos um pedido de'))->toBe('25,00');

    // E o de confirmação diz o que foi cobrado.
    Payment::first()->markAsPaid();
    $component->call('checkPayment')->assertSet('step', 3);

    expect(valorAnunciado($component->html(), 'O pagamento de'))->toBe('25,00');
});

it('em modo fake, uma compra com um telemóvel qualquer chega a paga', function () {
    config(['services.ifthenpay.env' => 'fake']);
    app()->forgetInstance(\App\Services\IfThenPay\MbWayClient::class);
    Http::fake();

    $component = Volt::test('shop.index')
        ->call('startCheckout', [['variantId' => cabaz('25.00')->id, 'quantity' => 1]])
        ->set('buyer_name', 'David Freitas')
        ->set('buyer_email', 'david@exemplo.pt')
        // Acaba em 3: era o que antes caía, sem se perceber, no desfecho "falhado".
        ->set('buyer_phone', '935566333')
        ->set('terms', true)
        ->call('placeOrder')
        ->assertSet('step', 2);

    // O "cliente" decide passados uns segundos.
    $this->travel(15)->seconds();

    $component->call('checkPayment')->assertSet('step', 3)->assertSee('Obrigado pelo seu contributo');

    expect(Order::first()->status)->toBe(Order::STATUS_PAID);
    Http::assertNothingSent();
});
