<?php

namespace Database\Seeders;

use App\Models\Story;
use Illuminate\Database\Seeder;

/**
 * A notícia que abre o Bazar Solidário.
 *
 * Fica num seeder próprio, e não no StorySeeder, porque esse apaga a tabela
 * antes de escrever: aqui a notícia tem de poder ser criada no servidor sem
 * levar as outras à frente. Por isso usa updateOrCreate — correr duas vezes
 * actualiza a mesma notícia em vez de criar uma segunda.
 *
 *     php artisan db:seed --class=BazarStorySeeder
 *
 * O url é um caminho absoluto do site: a notícia leva à página do bazar, em
 * vez de abrir uma página de notícia à parte.
 */
class BazarStorySeeder extends Seeder
{
    public function run(): void
    {
        Story::updateOrCreate(
            ['slug' => 'bazar-solidario'],
            [
                'title'    => 'Já abriu o Bazar Solidário',
                'subtitle' => null,
                // O mesmo texto do destaque na página principal, em
                // components/campaign/bazar.blade.php.
                'summary'  => 'Cabazes de alimentos, de higiene e de limpeza, leite e papas. '
                    .'Escolha o que quer oferecer e pague por MB Way. Cada compra chega '
                    .'às nossas crianças.',
                'image'    => '2026/12/bazar-solidario.webp',
                'date'     => now()->toDateString(),
                'visible'  => true,

                // Em destaque na página das notícias, no cartão ao lado da
                // mais recente.
                'is_featured' => true,

                'url' => '/bazar-solidario',
            ],
        );
    }
}
