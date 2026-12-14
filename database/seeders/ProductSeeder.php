<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * A true, todas as variantes custam um cêntimo, para testar o MB Way
     * contra a API real sem gastar dinheiro. A false, que é como o bazar
     * abriu ao público, cobra os preços da lista.
     *
     * Mudar isto não chega: os preços só mudam na próxima passagem do
     * seeder — php artisan db:seed --class=ProductSeeder
     */
    private const TEST_PRICES = false;

    /**
     * A descrição guarda os parágrafos do bazar separados por linha em
     * branco: o primeiro é a frase de abertura, o último o apelo final.
     */
    public function run(): void
    {
        // nome, slug, unidade base, descrição, [ [label, quantidade, preço, descrição da opção], … ]
        $products = [
            [
                'Cabaz alimentar', 'cabaz-alimentar', 'un',
                "Um cabaz alimenta sorrisos\n\n"
                ."Com o seu donativo, oferece um cabaz de alimentos essenciais para preparar as refeições das nossas crianças da Casa da Mamé e do CEET.\n\n"
                ."Os cabazes incluem arroz, massa, atum, salsichas, feijão, grão-de-bico, lentilhas, tomate e óleo, em diferentes quantidades e combinações. Estes alimentos são usados nas refeições, em conjunto com os alimentos frescos.\n\n"
                .'Ofereça um cabaz alimentar. Cada cabaz conta, cada gesto faz a diferença.',
                [
                    ['Essencial', 1, '10.00', 'Arroz, massa, atum, feijão, grão-de-bico, lentilhas e tomate pelado.'],
                    ['Completo', 1, '20.00', 'Arroz, massa, atum, salsichas, feijão, grão-de-bico, lentilhas e tomate pelado, em maior quantidade.'],
                ],
            ],
            [
                'Cabaz de higiene', 'cabaz-higiene', 'un',
                "Um cabaz de higiene, um gesto de cuidado\n\n"
                ."Com o seu donativo, oferece um cabaz de higiene pessoal para os cuidados diários das nossas crianças da Casa da Mamé e do CEET.\n\n"
                ."Tomar banho, escovar os dentes e cuidar da pele fazem parte do dia a dia na Casa da Mamé e no CEET. Ajude-nos a garantir estes cuidados às nossas crianças.\n\n"
                .'Ofereça um cabaz de higiene. Cada donativo é um gesto de carinho.',
                [
                    ['1 cabaz', 1, '5.00', 'Champô, gel de banho, pasta de dentes e loção corporal.'],
                ],
            ],
            [
                'Leite para lactentes', 'leite-lactentes', 'lata',
                "Leite para lactentes — alimente o futuro\n\n"
                ."Com o seu donativo, ajuda-nos a comprar uma lata de 800 g de leite para lactentes para os nossos bebés acompanhados pelo Banco de Leite da Na Rota dos Povos.\n\n"
                ."O seu donativo ajuda-nos a garantir o leite de que os nossos bebés precisam nos primeiros meses de vida.\n\n"
                .'Um pequeno gesto pode fazer uma grande diferença no início de uma vida!',
                [
                    ['800 g', 1, '20.00', 'Uma lata de 800 g de leite para lactentes.'],
                ],
            ],
            [
                'Leite em pó', 'leite-po', 'un',
                "Leite em pó — ajude a alimentar\n\n"
                ."Com o seu donativo, oferece uma embalagem de 680 g de leite em pó para as nossas crianças da Casa da Mamé e do CEET.\n\n"
                ."O seu donativo ajuda-nos a servir o leite que faz parte da alimentação diária das nossas crianças, essencial para o crescimento e bem-estar.\n\n"
                .'Cada embalagem conta, ajude-nos a fazer a diferença.',
                [
                    ['680 g', 1, '12.00', 'Uma embalagem de 680 g de leite em pó.'],
                ],
            ],
            [
                'Papas lácteas', 'papas-lacteas', 'un',
                "Papas lácteas — ajude a nutrir sorrisos\n\n"
                ."Com o seu donativo, ajuda-nos a comprar uma embalagem de 250 g de papa láctea para os nossos mais pequenos da Casa da Mamé e do CEET.\n\n"
                ."As papas fazem parte de uma alimentação variada, e são importantes para o crescimento e desenvolvimento.\n\n"
                .'Ajude-nos a garantir papas na mesa das nossas crianças!',
                [
                    ['250 g', 1, '3.50', 'Uma embalagem de 250 g de papa láctea.'],
                ],
            ],
            [
                'Cabaz de limpeza', 'cabaz-limpeza', 'un',
                "Cabaz de limpeza — ajude-nos a cuidar da nossa Casa\n\n"
                ."Todos os dias há roupa para lavar e espaços para limpar na Casa da Mamé e no CEET.\n\n"
                ."Com o seu donativo, ajuda-nos a comprar um cabaz com sabão para lavar a roupa à mão, detergente lava-tudo e lixívia para a limpeza dos espaços.\n\n"
                .'O seu donativo ajuda-nos a criar um ambiente mais limpo, seguro e acolhedor para todos!',
                [
                    ['1 cabaz', 1, '30.00', 'Sabão para lavar a roupa à mão, detergente lava-tudo e lixívia.'],
                ],
            ],

            // Sem variantes, de propósito: o azeite é uma necessidade da
            // campanha e não um artigo do bazar.
            //
            // Um produto vendável é o que tem pelo menos uma variante activa
            // — não há coluna is_sellable, a resposta vem dos dados. Sem
            // variantes, este aparece em /campanha e nunca no bazar.
            //
            // Vivia aqui com uma variante de 1 L, de quando o bazar vendia
            // produtos à unidade. Ao passar para cabazes saiu da lista, e o
            // NeedSeeder, que continua a precisar dele, deixou de arrancar.
            [
                'Azeite', 'azeite', 'L',
                'Ajude a preparar as refeições de quem precisa, contribuindo com um litro de azeite.',
                [],
            ],
        ];

        foreach ($products as [$name, $slug, $unit, $description, $variants]) {
            $product = Product::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'unit' => $unit, 'description' => $description],
            );

            if (empty($product->image)) {
                $product->update(['image' => "images/products/{$slug}.webp"]);
            }

            foreach ($variants as [$label, $quantity, $price, $variantDescription]) {
                $product->variants()->updateOrCreate(
                    ['label' => $label],
                    [
                        'quantity' => $quantity,
                        'price' => self::TEST_PRICES ? '0.01' : $price,
                        'description' => $variantDescription,
                    ],
                );
            }
        }
    }
}
