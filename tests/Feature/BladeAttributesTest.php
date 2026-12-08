<?php

use Illuminate\Support\Facades\File;

/**
 * Nenhum objecto Alpine escrito num atributo pode conter uma aspa dupla.
 *
 * O x-data="{ … }" é o valor de um atributo HTML delimitado por aspas duplas,
 * e no bazar tem mais de sessenta linhas de JavaScript. Uma aspa dupla lá
 * dentro — numa mensagem, num comentário — fecha o atributo onde ela está, e
 * o browser despeja o resto do código na página como texto à vista de todos.
 *
 * Aconteceu uma vez, num comentário com "Pagar 0,00 €": o atributo caiu de
 * 2649 para 1230 caracteres e o resto do objecto apareceu na página.
 *
 * Vê a causa e não o sintoma: percorre os blades todos, não precisa de a
 * página ser renderizada, e não lhe escapa um bloco escondido dentro de um
 * @if. Diz o ficheiro, a linha e o texto culpado.
 *
 * Só os blocos x-data="{ … }", e de propósito: aí o fecho pretendido é o }"
 * e sabe-se pela estrutura onde o atributo devia acabar. Num atributo
 * qualquer — um class de três linhas, um caminho de SVG — uma aspa que fecha
 * e outra a mais são indistinguíveis, e tentar cobri-los dava quatro falsos
 * positivos sem apanhar nada de novo. Ficam de fora os x-on: de poucas
 * linhas do banner e do perfil, que não têm delimitador.
 */
function blocosXData(string $conteudo): array
{
    $linhas = explode("\n", $conteudo);
    $blocos = [];
    $actual = null;

    foreach ($linhas as $numero => $linha) {
        if ($actual === null) {
            // Abre e não fecha na mesma linha: o objecto continua abaixo.
            if (preg_match('/x-data="\{\s*$/', $linha)) {
                $actual = ['inicio' => $numero + 1, 'linhas' => []];
            }

            continue;
        }

        // A linha que fecha o atributo: }" sozinho.
        if (preg_match('/^\s*\}"\s*$/', $linha)) {
            $blocos[] = $actual;
            $actual = null;

            continue;
        }

        $actual['linhas'][$numero + 1] = $linha;
    }

    return $blocos;
}

it('nenhum x-data multi-linha contém aspas duplas', function () {
    $blocos = [];
    $problemas = [];

    foreach (File::allFiles(resource_path('views')) as $ficheiro) {
        if (! str_ends_with($ficheiro->getFilename(), '.blade.php')) {
            continue;
        }

        $relativo = str_replace(resource_path('views') . '/', '', $ficheiro->getPathname());

        foreach (blocosXData($ficheiro->getContents()) as $bloco) {
            $blocos[] = $relativo . ':' . $bloco['inicio'];

            foreach ($bloco['linhas'] as $numero => $linha) {
                if (str_contains($linha, '"')) {
                    $problemas[] = "{$relativo}:{$numero}: " . trim($linha);
                }
            }
        }
    }

    expect($problemas)->toBe([]);

    // Os blocos que existem hoje. Se um deles desaparecer da lista sem
    // ninguém o ter tirado do código, o teste deixou de olhar para ele.
    expect($blocos)->toBe([
        'components/hero.blade.php:4',
        'livewire/shop/index.blade.php:322',
        'livewire/shop/index.blade.php:440',
    ]);
});
