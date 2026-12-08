<?php

use App\Models\Order;
use App\Models\User;
use Livewire\Volt\Volt;

beforeEach(function () {
    config(['app.admin_emails' => ['admin@exemplo.pt']]);
});

function pedido(array $attributes = []): Order
{
    return Order::create([
        'total'       => '25.00',
        'buyer_name'  => 'Maria Silva',
        'buyer_email' => 'maria@exemplo.pt',
        'buyer_phone' => '935566333',
        'tax_number'  => '123456789',
        ...$attributes,
    ]);
}

it('manda quem não tem sessão para o login', function () {
    $this->get('/admin/pagamentos')->assertRedirect('/login');
});

it('recusa contas que não são de administrador', function () {
    $this->actingAs(User::factory()->create(['email' => 'outro@exemplo.pt']))
        ->get('/admin/pagamentos')
        ->assertForbidden();
});

it('recusa o email de administrador por verificar', function () {
    $this->actingAs(User::factory()->unverified()->create(['email' => 'admin@exemplo.pt']))
        ->get('/admin/pagamentos')
        ->assertForbidden();
});

it('mostra os dados do formulário ao administrador', function () {
    pedido();

    $this->actingAs(User::factory()->create(['email' => 'Admin@Exemplo.pt']))
        ->get('/admin/pagamentos')
        ->assertOk()
        ->assertSee('Maria Silva')
        ->assertSee('maria@exemplo.pt')
        ->assertSee('935566333');
});

it('filtra por estado sem a pesquisa escapar ao filtro', function () {
    pedido(['buyer_name' => 'Ana Paga', 'status' => Order::STATUS_PAID]);
    pedido(['buyer_name' => 'Ana Pendente']);

    $this->actingAs(User::factory()->create(['email' => 'admin@exemplo.pt']));

    Volt::test('admin.orders-index')
        ->set('status', Order::STATUS_PAID)
        ->set('search', 'Ana')
        ->assertSee('Ana Paga')
        ->assertDontSee('Ana Pendente');
});

it('mostra o detalhe com NIF', function () {
    $order = pedido();

    $this->actingAs(User::factory()->create(['email' => 'admin@exemplo.pt']));

    Volt::test('admin.orders-index')
        ->call('show', $order->id)
        ->assertSee('Encomenda #' . $order->id)
        ->assertSee('123456789');
});

it('exporta CSV', function () {
    pedido();

    $this->actingAs(User::factory()->create(['email' => 'admin@exemplo.pt']));

    Volt::test('admin.orders-index')
        ->call('export')
        ->assertFileDownloaded('bazar-solidario-' . now()->format('Y-m-d') . '.csv');
});

/**
 * O requested tem duas leituras, e o estado gravado é o mesmo nas duas.
 *
 * Dentro dos 4 minutos o cliente está mesmo a decidir. Passados, já não há
 * ninguém a decidir e a ifthenpay não nos disse como acabou — chamar "À
 * espera do cliente" a esse fazia um pagamento encalhado há semanas
 * parecer-se com um que está a decorrer agora.
 */
it('distingue no painel um pagamento a decorrer de um encalhado', function () {
    $order = pedido(['status' => Order::STATUS_PENDING]);

    $payment = $order->payments()->create([
        'reference'           => 'T900',
        'method'              => 'mbway',
        'amount'              => '25.00',
        'status'              => \App\Models\Payment::STATUS_REQUESTED,
        'provider_request_id' => 'REQ-900',
        'expires_at'          => now()->addMinutes(4),
    ]);

    $admin = User::factory()->create(['email' => 'admin@exemplo.pt']);

    Volt::actingAs($admin)->test('admin.orders-index')
        ->assertSee('À espera do cliente')
        ->assertDontSee('Sem resposta da ifthenpay');

    // Os 4 minutos passam, e o estado gravado não muda.
    $this->travel(5)->minutes();

    Volt::actingAs($admin)->test('admin.orders-index')
        ->assertSee('Sem resposta da ifthenpay')
        ->assertDontSee('À espera do cliente');

    expect($payment->fresh()->status)->toBe(\App\Models\Payment::STATUS_REQUESTED);
});

/**
 * Rede, e não prova: não consegui pôr este teste a falhar.
 *
 * A falha que ele procura — código a vazar de um atributo cortado a meio —
 * precisa de um atributo com muitas linhas de código lá dentro, e o painel
 * não tem nenhum: injectei uma aspa solta num aria-label e nada vazou,
 * porque o que vinha depois era texto e não um objecto JavaScript.
 *
 * Fica porque mexeu-se nos blocos @php deste painel, e porque no dia em que
 * alguém lhe acrescentar um x-data a rede já cá está. Quem vê a causa em
 * todos os blades é o BladeAttributesTest.
 */
it('não despeja o PHP do painel na página', function () {
    $order = pedido(['status' => Order::STATUS_PENDING]);

    $order->payments()->create([
        'reference'  => 'T1',
        'method'     => 'mbway',
        'amount'     => '25.00',
        'status'     => \App\Models\Payment::STATUS_REQUESTED,
        'expires_at' => now()->addMinutes(4),
    ]);

    $admin = User::factory()->create(['email' => 'admin@exemplo.pt']);

    semCodigoAVazar(Volt::actingAs($admin)->test('admin.orders-index')->html());
});
