{{--
    Destaque do Bazar Solidário na página principal, acima do hero.

    O conteúdo não está preso a uma coluna ao centro: a fotografia encosta à
    esquerda, o texto segue-a e, em ecrãs largos, o botão separa-se e vai para
    a direita. Assim a faixa ocupa o ecrã todo sem precisar de enfeites a
    encher o meio.

    Os poucos enfeites que há vivem nos cantos, são tortos de propósito e
    vêm do lema da página (traços e quadrados do logótipo) e dos motivos
    geométricos dos tecidos da África Ocidental. Todos aria-hidden, sem
    apanhar cliques e escondidos no telemóvel.

    Quando a campanha acabar, apagar a linha que o chama em welcome.blade.php.
--}}
@php
    // O que mais há no bazar, além do cabaz da fotografia. As imagens são as
    // do catálogo, em public/images/products.
    // Cada uma inclinada para seu lado, como fotografias atiradas para cima
    // da mesa. Endireitam-se quando se lhes passa o rato por cima.
    $miniaturas = [
        ['cabaz-higiene.webp',  session('language') === 'en' ? 'Hygiene basket'  : 'Cabaz de higiene',  '-rotate-6'],
        ['leite-po.webp',       session('language') === 'en' ? 'Powdered milk'   : 'Leite em pó',       'rotate-3'],
        ['papas-lacteas.webp',  session('language') === 'en' ? 'Baby cereal'     : 'Papas lácteas',     '-rotate-3'],
        ['cabaz-limpeza.webp',  session('language') === 'en' ? 'Cleaning basket' : 'Cabaz de limpeza',  'rotate-6'],
    ];
@endphp

<section class="relative w-full overflow-hidden border-y border-stone-200 bg-white">

    {{-- Fundo branco, com duas camadas quase invisíveis: manchas de luz nas
         cores da marca em cantos opostos, e por cima uma trama de losangos a
         um terço da força que já teve. Juntas tiram o chapado ao branco sem
         voltar a pesar. As manchas vão em style e não em classe: a sintaxe
         de gradientes do Tailwind com vírgulas é frágil. Pelo Natal
         junta-se-lhes uma terceira, quente, no canto de cima à direita. --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
         style="background:
            radial-gradient(70rem 34rem at 8% -25%, rgba(145,190,74,.26), transparent 62%),
            radial-gradient(62rem 30rem at 96% 125%, rgba(0,131,179,.24), transparent 62%)@if (\App\Support\Natal::aDecorrer()),
            radial-gradient(54rem 28rem at 99% -16%, rgba(198,47,42,.13), transparent 60%)@endif;"></div>

    <svg aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full" fill="none">
        <defs>
            <pattern id="bazar-pano" width="146" height="128" patternUnits="userSpaceOnUse" patternTransform="rotate(-5)">
                <path d="M36 10 64 36 35 64 8 35Z" stroke="#0083b3" stroke-opacity=".045" stroke-width="2" stroke-linejoin="round"/>
                <path d="M104 72 118 86 103 101 90 85Z" stroke="#91be4a" stroke-opacity=".055" stroke-width="2" stroke-linejoin="round"/>
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#bazar-pano)"/>
    </svg>

    <div aria-hidden="true" class="pointer-events-none absolute inset-0 hidden md:block">

        {{-- Canto superior esquerdo: ziguezague de dentes desiguais --}}
        <svg class="absolute left-5 top-6 w-24 -rotate-2 lg:left-10 lg:w-32" viewBox="0 0 140 22" fill="none"
             stroke="#0083b3" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" stroke-opacity=".35">
            <path d="M3 17 13 5l11 13L35 6l9 11 11-12 10 13 11-12 9 12 12-13 10 12 11-11 9 12"/>
        </svg>

        {{-- Canto inferior esquerdo: quadrados do lema --}}
        <div class="absolute bottom-9 left-6 flex items-end gap-1.5 lg:left-12">
            <span class="h-2 w-2 -rotate-6 bg-nrp-blue/30"></span>
            <span class="h-3.5 w-3.5 rotate-3 bg-nrp-blue/50"></span>
            <span class="h-4 w-4 rotate-12 bg-nrp-green/80"></span>
        </div>

        {{-- Canto superior direito: estrelinhas --}}
        <svg class="absolute right-6 top-7 w-24 rotate-3 lg:right-12 lg:w-28" viewBox="0 0 100 70" fill="#91be4a" fill-opacity=".8">
            <path d="M18 2c1.6 8.6 5.4 12.4 14 14-8.6 1.6-12.4 5.4-14 14-1.6-8.6-5.4-12.4-14-14 8.6-1.6 12.4-5.4 14-14Z"/>
            <path d="M60 24c1 5.6 3.5 8.1 9.1 9.1-5.6 1-8.1 3.5-9.1 9.1-1-5.6-3.5-8.1-9.1-9.1 5.6-1 8.1-3.5 9.1-9.1Z" fill="#0083b3"/>
            <path d="M88 4c.7 3.9 2.4 5.6 6.3 6.3-3.9.7-5.6 2.4-6.3 6.3-.7-3.9-2.4-5.6-6.3-6.3 3.9-.7 5.6-2.4 6.3-6.3Z" fill="#0083b3" fill-opacity=".5"/>
        </svg>

        {{-- Canto inferior direito: losango torto e o caminho em pontos --}}
        <svg class="absolute bottom-16 right-10 hidden w-12 -rotate-12 lg:block" viewBox="0 0 44 44" fill="none"
             stroke="#91be4a" stroke-width="2.5" stroke-linejoin="round" stroke-opacity=".6">
            <path d="M23 3 41 21 20 41 3 22Z"/>
            <path d="M22 15 30 22 21 30 14 22Z" fill="#91be4a" fill-opacity=".2"/>
        </svg>
        <svg class="absolute -bottom-2 right-0 w-64 lg:w-80" viewBox="0 0 400 60" fill="none">
            <path d="M6 44C90 10 180 54 300 22c40-10 70-14 94-10"
                  stroke="#0083b3" stroke-width="3.5" stroke-linecap="round" stroke-opacity=".3"
                  stroke-dasharray="0 12" class="motion-safe:animate-route"/>
        </svg>
    </div>

    <div class="relative mx-auto flex w-full max-w-[120rem] flex-col items-center gap-8 px-6 py-12 md:flex-row md:gap-10 md:px-10 md:py-16 lg:gap-14 lg:px-16 2xl:gap-20 2xl:px-28">

        <a href="{{ route('shop.index') }}"
           class="group relative w-full max-w-sm shrink-0 md:w-1/3 lg:max-w-md 2xl:max-w-lg">
            <img src="{{ asset('images/products/cabaz-alimentar.webp') }}" alt=""
                 class="w-full -rotate-2 rounded-xl shadow-lg transition duration-300 group-hover:rotate-0 motion-reduce:transition-none motion-reduce:group-hover:-rotate-2">

            {{-- Gorro de Pai Natal pousado no canto da fotografia, de banda.
                 Aparece a 1 de dezembro e sai no dia de Reis, a par com a
                 estrela do menu e a neve — ver App\Support\Natal. --}}
            @if (\App\Support\Natal::aDecorrer())
                <svg aria-hidden="true" viewBox="0 0 182 118" fill="none"
                     class="absolute -left-4 -top-10 w-28 -rotate-[14deg] drop-shadow-md sm:-left-7 sm:w-32 lg:-left-9 lg:-top-12 lg:w-40">
                    {{-- Barrete inteiro num traço só: sobe pela esquerda,
                         passa o cimo e tomba para a direita, até à ponta.
                         A base vai por baixo do debrum, que a esconde. --}}
                    <path d="M20 95C18 52 38 14 70 13c42-1 80 26 92 58-14 8-30 18-46 16C100 85 52 98 20 95Z" fill="#cf3a35"/>
                    {{-- Sombra da dobra, por baixo da queda: o único troço
                         do avesso que se vê. --}}
                    <path d="M162 71c-14 8-30 18-46 16 22-6 36-10 46-16Z" fill="#a62622"/>
                    {{-- Debrum: um traço grosso de pontas redondas. --}}
                    <path d="M26 92 104 92" stroke="#fdfdfd" stroke-width="30" stroke-linecap="round"/>
                    {{-- Pompom, a tapar a ponta --}}
                    <circle cx="161" cy="70" r="16" fill="#fdfdfd"/>
                </svg>
            @endif
        </a>

        {{-- Texto e botão: lado a lado a partir de xl, para o apelo chegar à
             margem direita em vez de ficar tudo amontoado à esquerda. --}}
        <div class="w-full text-center md:text-left min-[1800px]:flex min-[1800px]:items-center min-[1800px]:justify-between min-[1800px]:gap-14">

            <div class="min-[1800px]:max-w-3xl">

                <p class="text-sm font-bold uppercase tracking-widest text-[#5f9d11]">
                    {{ session('language') === 'en' ? 'Now open' : 'Já aberto' }}
                </p>

                <h2 class="mt-2 text-4xl font-bold leading-tight text-[#0f3a5d] md:text-5xl 2xl:text-6xl">
                    {{ session('language') === 'en' ? 'Solidarity Bazaar' : 'Bazar Solidário' }}
                </h2>

                {{-- Risco à mão por baixo do título --}}
                <svg aria-hidden="true" class="mx-auto mt-2 w-56 md:mx-0 md:w-72" viewBox="0 0 280 16" fill="none">
                    <path d="M4 11c46-7 92-9 138-5 42 3 82 1 134-4"
                          stroke="#91be4a" stroke-width="5" stroke-linecap="round"/>
                </svg>

                @if (session('language') === 'en')
                    <p class="mt-4 text-xl leading-relaxed text-slate-700 2xl:text-2xl">
                        Food, hygiene and cleaning baskets, milk and baby cereal. Choose what you
                        want to give and pay by MB Way — every purchase reaches our children.
                    </p>
                @else
                    <p class="mt-4 text-xl leading-relaxed text-slate-700 2xl:text-2xl">
                        Cabazes de alimentos, de higiene e de limpeza, leite e papas. Escolha o que
                        quer oferecer e pague por MB Way. Cada compra chega às nossas crianças.
                    </p>
                @endif
            </div>

            {{-- O que lá se vende, entre o texto e o botão: é isto que enche
                 o meio da faixa nos ecrãs largos, onde antes era só vazio.
                 Em duas linhas a partir de xl, numa só abaixo disso. --}}
            <ul class="mt-7 flex shrink-0 list-none flex-wrap items-center justify-center gap-3 p-0 md:justify-start min-[1800px]:mt-0 min-[1800px]:grid min-[1800px]:grid-cols-2">
                @foreach ($miniaturas as [$ficheiro, $legenda, $inclinacao])
                    <li>
                        <img src="{{ asset('images/products/' . $ficheiro) }}" alt="{{ $legenda }}" title="{{ $legenda }}"
                             class="h-16 w-16 rounded-xl object-cover shadow-md ring-1 ring-stone-200 transition duration-300 hover:rotate-0 motion-reduce:transition-none 2xl:h-20 2xl:w-20 {{ $inclinacao }}">
                    </li>
                @endforeach
            </ul>

            <a href="{{ route('shop.index') }}"
               class="mt-7 inline-block shrink-0 rounded-full bg-[#5f9d11] px-10 py-4 text-xl font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#6fb015] hover:shadow-xl motion-reduce:transition-none min-[1800px]:mt-0">
                {{ session('language') === 'en' ? 'Visit the bazaar' : 'Visitar o bazar' }}
            </a>
        </div>
    </div>
</section>
