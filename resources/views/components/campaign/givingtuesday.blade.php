<section class="w-full border-y border-stone-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-col items-center gap-8 px-6 py-12 md:flex-row md:gap-14 md:py-16">

        <a href="{{ route('campaigns.givingweek') }}"
           class="w-full max-w-sm shrink-0 transition-opacity hover:opacity-90 md:w-2/5">
            <img src="{{ asset('posters/campaign/2026/giving_tuesday.png') }}"
                 alt="GivingTuesday — Na Rota dos Povos" class="w-full">
        </a>

        <div class="text-center md:text-left">

            <p class="text-sm font-bold uppercase tracking-widest text-[#5f9d11]">
                1 a 5 de dezembro
            </p>

            <h2 class="mt-2 text-4xl font-bold leading-tight text-[#0f3a5d] md:text-5xl">
                Dar Leite, Dar Futuro
            </h2>

            <p class="mt-4 max-w-xl text-xl leading-relaxed text-slate-700">
                Queremos angariar <strong class="text-[#0f3a5d]">1 600 €</strong> para o Banco de Leite
                de Catió: 80 latas de leite de substituição materna, compradas localmente.
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-5 md:justify-start">
                <a href="{{ route('campaigns.givingweek') }}"
                   class="inline-block rounded-full bg-[#5f9d11] px-10 py-4 text-xl font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#6fb015] hover:shadow-xl">
                    Conhecer a campanha
                </a>
                <span class="text-lg font-semibold text-slate-500">Objetivo: 1 600 €</span>
            </div>

        </div>
    </div>
</section>
