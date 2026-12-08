<x-guestLayout>

    @section('social_description', 'Dar Leite, Dar Futuro — #GivingWeek 2026')
    @section('social_image', '/posters/campaign/2026/giving_tuesday.jpeg')

    {{-- A campanha decorreu de 1 a 5 de dezembro; a partir daí a página fica datada. --}}
    @if (now()->startOfDay()->greaterThan('2026-12-05'))
        <div class="border-b border-amber-200 bg-amber-50 px-6 py-4">
            <p class="mx-auto max-w-3xl text-center text-[#0f3a5d]">
                Esta campanha decorreu de <strong>1 a 5 de dezembro de 2026</strong> e já terminou.
                O Banco de Leite de Catió continua a precisar de apoio, e os donativos pelos
                contactos abaixo são sempre bem-vindos.
            </p>
        </div>
    @endif

    {{-- O cartaz da campanha --}}
    <h1 class="sr-only">Dar Leite, Dar Futuro — GivingWeek 2026, 1 600 € para o Banco de Leite de Catió</h1>
    <img src="{{ asset('posters/campaign/2026/giving_tuesday.jpeg') }}"
         alt="Dar Leite, Dar Futuro — GivingWeek 2026, de 1 a 5 de dezembro. Objetivo: 1600 € para o Banco de Leite de Catió."
         class="mx-auto w-full max-w-3xl px-4 py-8">

    {{-- O objectivo, sobre o azul claro do cartaz --}}
    <div class="bg-[#eef8fa] py-12">
        <p class="mx-auto max-w-4xl px-6 text-center text-2xl text-[#0f3a5d]">
            Nesta GivingWeek, queremos angariar <strong>1 600 €</strong> para comprar localmente
            <strong>80 latas</strong> de leite de substituição materna (900 g), dos tipos 1 e 2,
            conforme as necessidades das crianças.
        </p>
    </div>

    {{-- O Banco de Leite --}}
    <p class="mx-auto max-w-4xl px-6 py-12 text-center">
        O <strong>Banco de Leite</strong> da Na Rota dos Povos apoia, em média, 20 bebés com menos de
        1 ano em Catió, no sul da Guiné-Bissau. A maioria são órfãos de mãe. Apoiamos também bebés
        cujas mães, por doença ou subnutrição, não conseguem amamentar.
    </p>

    {{-- Como doar: MB Way e IBAN lado a lado, separados pelo traço verde --}}
    <div class="mx-auto grid max-w-5xl items-center gap-8 px-6 pb-4 md:grid-cols-2">

        <div class="flex items-center justify-center gap-4">
            <img src="{{ asset('images/campanhas/2026/mbway.png') }}" alt="MB WAY" class="h-12 w-auto">
            <button type="button" onclick="copyToClipboard(this, '932412050')"
                    class="rounded-full bg-[#5f9d11] px-8 py-3 text-2xl font-bold text-white hover:bg-[#6fb015]">
                932 412 050
            </button>
        </div>

        <div class="flex items-center justify-center gap-4 md:border-l-2 md:border-nrp-green">
            <span class="text-2xl font-bold text-[#b72f33]">Código IBAN</span>
            <button type="button" onclick="copyToClipboard(this, 'PT50003604079910601504019')"
                    class="rounded-2xl bg-[#5f9d11] px-6 py-3 text-xl font-bold leading-tight text-white hover:bg-[#6fb015]">
                PT50 0036 0407<br>99106015040 19
            </button>
        </div>

    </div>

    <p class="pb-10 text-center text-sm text-gray-500">Clique no número ou no IBAN para copiar.</p>

    {{-- Banda final: Ser Solidário --}}
    <div class="bg-[#e8f6f9] py-10">

        <p class="text-center text-2xl font-bold text-[#0f3a5d]">MB WAY Ser Solidário:</p>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-6 px-6">
            <img src="{{ asset('images/campanhas/2026/ser-solidario.png') }}" alt="" class="h-16 w-auto">
            <span class="rounded-2xl bg-[#5f9d11] px-10 py-5 text-2xl font-bold text-white md:text-3xl">
                Associação Na Rota dos Povos
            </span>
        </div>

        <ol class="mx-auto mt-8 max-w-md list-decimal px-6 text-[#0f3a5d]">
            <li>Abrir a app MB Way</li>
            <li>Escolher o ícone "Ser Solidário"</li>
            <li>Escolher "Associação Na Rota dos Povos"</li>
            <li>Escolher o valor a doar e confirmar</li>
        </ol>

    </div>

    <script>
        function copyToClipboard(button, value) {
            navigator.clipboard.writeText(value);

            button.dataset.original = button.dataset.original || button.innerHTML;
            button.innerHTML = "Copiado!";

            setTimeout(function () {
                button.innerHTML = button.dataset.original;
            }, 1500);
        }
    </script>

</x-guestLayout>
