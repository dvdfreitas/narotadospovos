<?php

use App\Support\Natal;
use Illuminate\Support\Carbon;

/**
 * Os enfeites de Natal têm de desaparecer sozinhos no dia de Reis. Ninguém
 * se vai lembrar de os ir desligar a 6 de janeiro.
 */
it('acende os enfeites de 1 de dezembro a 5 de janeiro', function (string $data, bool $esperado) {
    Carbon::setTestNow(Carbon::parse($data, 'Europe/Lisbon'));

    expect(Natal::aDecorrer())->toBe($esperado);
})->with([
    'véspera de dezembro'    => ['2026-11-30 23:59', false],
    'primeiro de dezembro'   => ['2026-12-01 00:01', true],
    'natal'                  => ['2026-12-25 12:00', true],
    'último minuto do dia 5' => ['2027-01-05 23:59', true],
    'dia de Reis'            => ['2027-01-06 00:01', false],
    'tarde de Reis'          => ['2027-01-06 18:00', false],
    'verão'                  => ['2027-07-15 12:00', false],
]);

/**
 * A aplicação guarda as horas em UTC. À meia-noite de Lisboa, em janeiro,
 * em UTC ainda é o dia anterior — se a conta fosse feita em UTC, os
 * enfeites ficariam mais um dia.
 */
it('conta os dias pela hora de Portugal e não pela do servidor', function () {
    Carbon::setTestNow(Carbon::parse('2027-01-06 00:30', 'Europe/Lisbon')->utc());

    expect(Natal::aDecorrer())->toBeFalse();
});
