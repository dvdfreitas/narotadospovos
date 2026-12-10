<x-mail::message>
# Donativo recebido!

Olá {{ $order->buyer_name }},

Muito obrigado por apoiar a Na Rota dos Povos através do Bazar Solidário!

A sua contribuição ajuda-nos a cuidar das nossas crianças e a garantir
alimentos, higiene e bens essenciais.

Agradecemos a sua generosidade e confiança e, acima de tudo, por fazer a
diferença na vida das nossas crianças.

<x-mail::table>
| Produto | Qt. | Valor |
|:--------|:---:|------:|
@foreach ($order->items as $item)
| {{ $item->product_name }} ({{ $item->variant_label }}) | {{ $item->quantity }} | {{ number_format($item->lineTotal(), 2, ',', ' ') }} € |
@endforeach
| **Total** | | **{{ number_format($order->total, 2, ',', ' ') }} €** |
</x-mail::table>

{{-- O <br>: em Markdown, duas linhas seguidas juntam-se numa só. A hora
     guarda-se em UTC e mostra-se na de Portugal, que é a do comprador. --}}
**Referência:** {{ $order->access_code }}<br>
**Data:** {{ $payment->confirmed_at?->copy()->tz('Europe/Lisbon')->format('d/m/Y \à\s H:i') }}

{{-- Em vez de pedir que guardem a referência, lembrar que ela já está
     guardada aqui: este email é o registo, e responder-lhe chega. --}}
Não precisa de tomar nota: a referência fica aqui, neste email. Se quiser
falar connosco sobre este contributo, basta responder a esta mensagem.

@if ($order->tax_number)
O recibo será emitido com o contribuinte {{ $order->tax_number }}.
@endif

A equipa {{ config('app.name') }}

<x-mail::subcopy>
Recebeu esta mensagem porque fez um contributo no Bazar Solidário.
Se não foi você, responda a este email e nós tratamos do assunto.
</x-mail::subcopy>
</x-mail::message>
