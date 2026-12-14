<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Quando é Natal no site.
 *
 * Decide quem aparece e quem desaparece sozinho: a neve e os enfeites do
 * menu. De 1 de dezembro a 5 de janeiro, inclusive — no dia de Reis já não
 * há nada, como manda a tradição de arrumar as decorações nesse dia.
 *
 * As datas lêem-se na hora de Portugal e não na do servidor: a aplicação
 * guarda tudo em UTC, e à meia-noite de 5 para 6 de janeiro isso daria um
 * dia de diferença.
 */
class Natal
{
    public const INICIO_MES = 12;
    public const INICIO_DIA = 1;

    /** Último dia com enfeites. A 6 de janeiro já não se vê nada. */
    public const FIM_MES = 1;
    public const FIM_DIA = 5;

    public static function aDecorrer(?CarbonInterface $agora = null): bool
    {
        $agora = ($agora ?? Carbon::now())->copy()->timezone('Europe/Lisbon');

        if ($agora->month === self::INICIO_MES) {
            return $agora->day >= self::INICIO_DIA;
        }

        if ($agora->month === self::FIM_MES) {
            return $agora->day <= self::FIM_DIA;
        }

        return false;
    }
}
