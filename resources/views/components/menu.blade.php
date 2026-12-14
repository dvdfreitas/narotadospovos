<nav class="bg-white border-b border-gray-200 dark:bg-gray-900 dark:border-gray-800">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto px-4 py-3">

        <a href="/" class="relative flex items-center">
            <img src="/images/novologo.png" class="h-10 w-auto" alt="Logo Na Rota dos Povos" />

            {{-- Enfeite de Natal: uma estrela torta pousada no canto do
                 logótipo. Não ocupa espaço na barra, que já vai cheia, e
                 desaparece sozinha no dia de Reis — ver App\Support\Natal. --}}
            @if (\App\Support\Natal::aDecorrer())
                <span aria-hidden="true" class="absolute -right-4 -top-2.5">
                    {{-- O piscar fica no span e a inclinação no desenho:
                         postos no mesmo elemento, a animação apagava a
                         rotação. Quem pediu menos movimento ao sistema vê
                         a estrela quieta. --}}
                    <span class="block motion-safe:animate-brilho">
                        <svg class="w-6 rotate-12 drop-shadow-sm" viewBox="0 0 32 32" fill="#e8b53f">
                            <path d="M16 2.5c1.4 4.6 3.1 8.1 6 9.8 3 1.8 5.4 1.9 7.8 2.2-3.4 1.4-6 2.3-7.9 4.6-2 2.3-2.9 5.3-3.6 9.1-1.3-3.9-2.3-6.9-4.6-8.8-2.2-1.8-5-2.4-8.2-3.1 3.5-1 6.2-1.8 8.1-3.8 1.8-2 2.3-5.1 2.4-10Z"/>
                        </svg>
                    </span>
                    {{-- Três faíscas à volta, nas cores da casa, cada uma
                         com o seu atraso: acendem à vez, como luzes de
                         Natal, e nunca estão todas acesas ao mesmo tempo. --}}
                    <span class="absolute -right-2.5 -top-0.5 block w-3 motion-safe:animate-faisca">
                        <svg class="w-full -rotate-6" viewBox="0 0 24 24" fill="#91be4a">
                            <path d="M12 0c1 6.4 4.6 10 11 11-6.4 1-10 4.6-11 11-1-6.4-4.6-10-11-11 6.4-1 10-4.6 11-11Z"/>
                        </svg>
                    </span>
                    <span class="absolute -right-4 top-4 block w-2 motion-safe:animate-faisca [animation-delay:700ms]">
                        <svg class="w-full rotate-12" viewBox="0 0 24 24" fill="#e8b53f">
                            <path d="M12 0c1 6.4 4.6 10 11 11-6.4 1-10 4.6-11 11-1-6.4-4.6-10-11-11 6.4-1 10-4.6 11-11Z"/>
                        </svg>
                    </span>
                    <span class="absolute -left-3 top-0 block w-2 motion-safe:animate-faisca [animation-delay:1400ms]">
                        <svg class="w-full -rotate-12" viewBox="0 0 24 24" fill="#0083b3">
                            <path d="M12 0c1 6.4 4.6 10 11 11-6.4 1-10 4.6-11 11-1-6.4-4.6-10-11-11 6.4-1 10-4.6 11-11Z"/>
                        </svg>
                    </span>
                </span>
            @endif
        </a>

        <button data-collapse-toggle="navbar-multi-level" type="button" class="inline-flex items-center p-2 text-gray-900 rounded-md md:hidden hover:bg-gray-50 focus:outline-none transition-colors dark:text-gray-400 dark:hover:bg-gray-800" aria-controls="navbar-multi-level" aria-expanded="false">
            <span class="sr-only">Menu</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <div class="hidden w-full md:block md:w-auto" id="navbar-multi-level">
            <ul class="flex flex-col md:flex-row items-center space-y-2 md:space-y-0 md:space-x-2 mt-4 md:mt-0 font-medium">

                <li class="w-full md:w-auto">
                    @php $isWhoActive = request()->routeIs(['about', 'board', 'tales', 'statutes', 'reports']); @endphp
                    <button id="whoNavbarLink" data-dropdown-toggle="whoDropdownNavbar"
                        class="flex items-center justify-between w-full py-2 px-4 text-xs tracking-[0.1em] transition-all duration-200
                        {{ $isWhoActive ? 'text-gray-900 border-b-2 border-nrp-green font-bold' : 'text-gray-900 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                        {{ session('language') === 'en' ? 'WHO WE ARE' : 'QUEM SOMOS' }}
                        <svg class="w-3 h-3 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div id="whoDropdownNavbar" class="z-20 hidden bg-white border border-gray-200 shadow-xl rounded-sm w-48 dark:bg-gray-800 dark:border-gray-700">
                        <ul class="text-xs text-gray-900 dark:text-gray-200 uppercase tracking-wider">
                            <li><a href="{{ route('about') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">{{ session('language') === 'en' ? 'About us' : 'Sobre nós' }}</a></li>
                            <li><a href="{{ route('board') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">{{ session('language') === 'en' ? 'Board' : 'Órgãos sociais' }}</a></li>
                            <li><a href="{{ route('tales') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">{{ session('language') === 'en' ? 'Histories' : 'Histórias' }}</a></li>
                            <li><a href="{{ route('statutes') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">{{ session('language') === 'en' ? 'Statutes' : 'Estatutos' }}</a></li>
                            <li class="border-t border-gray-200 dark:border-gray-700">
                                <a href="{{ route('reports') }}" class="block px-4 py-3 font-bold hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">{{ session('language') === 'en' ? 'Reports' : 'Relatórios' }}</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="w-full md:w-auto">
                    @php $isProjectActive = request()->routeIs('projects.*'); @endphp
                    <button id="projectNavbarLink" data-dropdown-toggle="projectDropdownNavbar"
                        class="flex items-center justify-between w-full py-2 px-4 text-xs tracking-[0.1em] transition-all duration-200
                        {{ $isProjectActive ? 'text-gray-900 border-b-2 border-nrp-green font-bold' : 'text-gray-900 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                        {{ session('language') === 'en' ? 'PROJECTS' : 'PROJETOS' }}
                        <svg class="w-3 h-3 ms-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div id="projectDropdownNavbar" class="z-20 hidden bg-white border border-gray-200 shadow-xl rounded-sm w-56 dark:bg-gray-800 dark:border-gray-700">
                        <ul class="text-xs text-gray-900 dark:text-gray-200 uppercase tracking-wider">
                            <li><a href="{{ route('projects.education') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all border-l-2 border-transparent hover:border-nrp-green">{{ session('language') === 'en' ? 'Education support' : 'Apoio à educação' }}</a></li>
                            <li><a href="{{ route('projects.mame') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all border-l-2 border-transparent hover:border-nrp-green">Casa da Mamé</a></li>
                            <li><a href="{{ route('projects.ceet') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all border-l-2 border-transparent hover:border-nrp-green">CEET</a></li>
                            <li><a href="{{ route('projects.health') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all border-l-2 border-transparent hover:border-nrp-green">{{ session('language') === 'en' ? 'Health support' : 'Apoio à saúde' }}</a></li>
                            <li><a href="{{ route('projects.academy') }}" class="block px-4 py-3 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all border-l-2 border-transparent hover:border-nrp-green">{{ session('language') === 'en' ? 'Sports academy' : 'Academia desportiva' }}</a></li>
                        </ul>
                    </div>
                </li>

                <li class="w-full md:w-auto">
                    <a href="{{ route('help') }}"
                        class="block py-2 px-4 text-xs tracking-[0.1em] transition-all duration-200
                        {{ request()->routeIs('help') ? 'text-gray-900 border-b-2 border-nrp-green font-bold' : 'text-gray-900 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                        {{ session('language') === 'en' ? 'HOW TO HELP' : 'COMO AJUDAR' }}
                    </a>
                </li>

                <li class="w-full md:w-auto">
                    <a href="{{ route('shop.index') }}"
                        class="block py-2 px-4 text-xs tracking-[0.1em] transition-all duration-200
                        {{ request()->routeIs('shop.index') ? 'text-gray-900 border-b-2 border-nrp-green font-bold' : 'text-gray-900 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-800' }}">
                        {{ session('language') === 'en' ? 'SOLIDARITY BAZAAR' : 'BAZAR SOLIDÁRIO' }}
                    </a>
                </li>

                <li class="flex items-center md:ml-4 pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-gray-200 md:pl-4 dark:border-gray-700">
                    <x-language-switch/>
                </li>
            </ul>
        </div>
    </div>

    {{-- Só com sessão iniciada: um atalho discreto para o painel, fora do menu do público. --}}
    @auth
        <div class="border-t border-gray-100 bg-gray-50 dark:border-gray-800 dark:bg-gray-950">
            <div class="max-w-screen-xl mx-auto flex justify-end px-4">
                <a href="{{ route('dashboard') }}"
                    class="group inline-flex items-center gap-1.5 py-1.5 text-xs text-gray-600 hover:text-gray-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-nrp-blue dark:text-gray-400 dark:hover:text-white">
                    <svg class="h-3.5 w-3.5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 8a3 3 0 100-6 3 3 0 000 6zM3.465 14.493a1.23 1.23 0 00.41 1.412A9.957 9.957 0 0010 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 00-13.074.003z" /></svg>
                    <span class="font-semibold text-gray-900 dark:text-white">{{ strtok(auth()->user()->name, ' ') }}</span>
                    <span aria-hidden="true" class="text-gray-300">·</span>
                    {{ session('language') === 'en' ? 'Dashboard' : 'Painel' }}
                    <svg class="h-3 w-3 transition-transform group-hover:translate-x-0.5 motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </a>
            </div>
        </div>
    @endauth
</nav>
