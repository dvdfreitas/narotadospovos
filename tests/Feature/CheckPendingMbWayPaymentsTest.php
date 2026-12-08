<?php

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;

/**
 * Um pagamento à espera de decisão, com os 4 minutos a contar de agora.
 */
function pagamentoRequested(): Payment
{
    $order = Order::create([
        'total'       => '25.00',
        'buyer_name'  => 'David Freitas',
        'buyer_email' => 'david@exemplo.pt',
        'buyer_phone' => '935566333',
    ]);

    return $order->payments()->create([
        'reference'           => 'T' . fake()->unique()->numberBetween(1, 99999),
        'method'              => 'mbway',
        'amount'              => '25.00',
        'status'              => Payment::STATUS_REQUESTED,
        'provider_request_id' => 'REQ-1',
        'expires_at'          => now()->addMinutes(4),
    ]);
}

/** A ifthenpay responde um código que não sabemos ler: fica em requested. */
function respostaIlegivel(): void
{
    Http::fake(['api.ifthenpay.com/*' => Http::response([
        'Status' => '777', 'Message' => 'código que não conhecemos',
    ])]);
}

it('não consulta enquanto o cliente ainda pode aprovar', function () {
    respostaIlegivel();
    pagamentoRequested();

    $this->artisan('mbway:check-pending')->assertSuccessful();

    Http::assertNothingSent();
});

it('consulta a cada passagem na primeira hora depois de expirar', function () {
    respostaIlegivel();
    $payment = pagamentoRequested();

    $this->travel(5)->minutes();
    $this->artisan('mbway:check-pending');
    Http::assertSentCount(1);

    // Ainda dentro da primeira hora: volta a perguntar.
    $this->travel(10)->minutes();
    $this->artisan('mbway:check-pending');
    Http::assertSentCount(2);

    expect($payment->fresh()->status)->toBe(Payment::STATUS_REQUESTED);
});

/**
 * Passada a primeira hora, uma vez por hora e não uma por minuto.
 *
 * Se sessenta respostas não disseram nada que soubéssemos ler, a sessenta e
 * uma não vai dizer. Mas também não se desiste: no dia em que a ifthenpay
 * responder, sabemo-lo dentro de uma hora.
 */
it('espaça as consultas depois da primeira hora', function () {
    respostaIlegivel();
    $payment = pagamentoRequested();

    $this->travel(5)->minutes();
    $this->artisan('mbway:check-pending');
    Http::assertSentCount(1);

    // Hora e pouco depois de expirar, e consultado há 65 minutos: pergunta.
    $this->travel(65)->minutes();
    $this->artisan('mbway:check-pending');
    Http::assertSentCount(2);

    // Um minuto depois, não: já não está na primeira hora e acabou de ser
    // consultado. É este o minuto que antes dava uma consulta, para sempre.
    $this->travel(1)->minutes();
    $this->artisan('mbway:check-pending');
    Http::assertSentCount(2);

    // Passada mais uma hora, volta a perguntar.
    $this->travel(60)->minutes();
    $this->artisan('mbway:check-pending');
    Http::assertSentCount(3);

    expect($payment->fresh()->status)->toBe(Payment::STATUS_REQUESTED);
});

it('resolve o pagamento quando a ifthenpay responde', function () {
    Http::fake(['api.ifthenpay.com/*' => Http::response(['Status' => '101', 'Message' => 'Expired'])]);

    $payment = pagamentoRequested();

    $this->travel(5)->minutes();
    $this->artisan('mbway:check-pending');

    expect($payment->fresh()->status)->toBe(Payment::STATUS_EXPIRED);

    // E a encomenda deixa de estar à espera de dinheiro que não vem.
    expect($payment->payable->fresh()->status)->toBe(Order::STATUS_EXPIRED);
});

it('deixa em paz um pagamento já resolvido', function () {
    respostaIlegivel();
    $payment = pagamentoRequested();
    $payment->markAsExpired();

    $this->travel(5)->minutes();
    $this->artisan('mbway:check-pending');

    Http::assertNothingSent();
});

it('aguenta a ifthenpay em baixo sem parar os restantes', function () {
    // Contado na própria closure: um pedido que lança excepção não entra no
    // histórico do Http::fake, e o assertSentCount via zero.
    $tentativas = 0;

    Http::fake(function () use (&$tentativas) {
        $tentativas++;

        throw new \Illuminate\Http\Client\ConnectionException('timeout');
    });

    $primeiro = pagamentoRequested();
    $segundo = pagamentoRequested();

    $this->travel(5)->minutes();

    // Nenhum resolve, e o comando não rebenta a meio: os dois foram tentados.
    $this->artisan('mbway:check-pending')->assertSuccessful();

    expect($tentativas)->toBe(2);

    expect($primeiro->fresh()->status)->toBe(Payment::STATUS_REQUESTED)
        ->and($segundo->fresh()->status)->toBe(Payment::STATUS_REQUESTED);
});
