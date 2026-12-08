<?php

namespace App\Services\Payments;

use App\Mail\ContributionConfirmed;
use App\Mail\ContributionReceived;
use App\Models\Order;
use App\Models\Payment;
use App\Services\IfThenPay\MbWayClient;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Pergunta à ifthenpay o que aconteceu a um pagamento e aplica o resultado.
 *
 * Existe porque três sítios precisam da mesma regra: o ecrã de espera, o job
 * de polling e o controlador da notificação. Sem isto, a tradução entre os
 * códigos deles e os nossos estados ficava escrita três vezes.
 *
 * Códigos e significados: documentation/ifthenpay.md
 */
class CheckMbWayPayment
{
    public function __construct(
        private readonly MbWayClient $client,
    ) {}

    /**
     * Sem try/catch de propósito: se a ifthenpay não responder, a
     * MbWayUnavailableException sobe para quem chamou, e cada um decide o que
     * fazer com ela. O mbway:check-pending avisa e tenta no ciclo seguinte; o
     * controlador da notificação regista e responde 200, porque já guardou o
     * corpo cru e a notificação não se repete.
     * O ecrã de espera deixa-se estar e pergunta no poll seguinte.
     * Apanhá-la aqui obrigava os três ao mesmo comportamento.
     */
    public function check(Payment $payment): Payment
    {
        // Já resolvido, ou sem identificador para consultar. O segundo é o
        // caso do unknown: o timeout deixou-nos sem RequestId, e só a
        // notificação ou a reconciliação o recuperam.
        if ($payment->isFinal() || $payment->provider_request_id === null) {
            return $payment;
        }

        $status = $this->client->checkStatus($payment->provider_request_id);

        // O last_checked_at diz quando eles nos responderam pela última vez.
        // Gravado aqui, e não no comando, porque quem consulta é este método —
        // venha a chamada do ecrã, da notificação ou do mbway:check-pending.
        //
        // O now() muda sempre, e por isso a escrita acontece sempre. Era essa
        // a falha do updated_at: com a mesma resposta de volta, o Eloquent não
        // escrevia nada e o timestamp ficava parado.
        $payment->update([
            'provider_status'  => $status->status,
            'provider_message' => $status->message,
            'last_checked_at'  => now(),
        ]);

        // Sem default a adivinhar: um código desconhecido deixa o pagamento
        // onde está, para ser consultado de novo mais tarde.
        match (true) {
            $status->isPaid()     => $this->confirm($payment),
            $status->isRejected() => $payment->markAsRejected(),
            $status->isExpired()  => $payment->markAsExpired(),
            default               => null,
        };

        return $payment;
    }

    /**
     * Marca como pago e agradece.
     *
     * O email vai para a fila, por isso esta chamada não espera pelo servidor
     * de email. Ainda assim fica protegida: se a fila estiver mal configurada
     * ou o Mailable rebentar ao ser serializado, o pagamento continua pago e
     * o erro fica no log.
     *
     * Só agradece quem fez a transição: se outro caminho chegou primeiro,
     * o email já é dele.
     *
     * Um email que não sai não pode desfazer um pagamento que entrou.
     *
     * O pagamento e a encomenda mudam na mesma transação: um pagamento pago
     * com a encomenda ainda pendente deixava o comprador fora da lista
     * pública e o dinheiro fora das contas da página de pagamentos.
     */
    private function confirm(Payment $payment): void
    {
        $payable = DB::transaction(function () use ($payment) {
            if (! $payment->markAsPaid()) {
                return null;
            }

            $payable = $payment->payable;

            if ($payable instanceof Order) {
                $payable->update([
                    'status'  => Order::STATUS_PAID,
                    'paid_at' => $payment->confirmed_at,
                ]);
            }

            return $payable;
        });

        if (! $payable instanceof Order) {
            return;
        }

        // Cada mensagem tem o seu trabalho na fila: uma falha no email do
        // comprador não impede o aviso interno, nem o contrário.
        foreach ([
            [$payable->buyer_email, new ContributionConfirmed($payable, $payment)],
            [config('mail.bazar_address'), new ContributionReceived($payable, $payment)],
        ] as [$recipient, $mail]) {
            try {
                Mail::to($recipient)->send($mail);
            } catch (\Throwable $e) {
                Log::error('Falha ao enviar confirmação de contributo', [
                    'payment_id' => $payment->id,
                    'reference'  => $payment->reference,
                    'mail'      => $mail::class,
                    'erro'      => $e->getMessage(),
                ]);
            }
        }
    }
}
