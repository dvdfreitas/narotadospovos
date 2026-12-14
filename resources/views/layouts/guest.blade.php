
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="only light">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" type="image/png" sizes="160x161" href="{{ asset('images/logo.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

        {{-- Só quando a página define a secção: um og:title vazio sobrepõe-se
             ao que a própria página empurre com @push('meta'), e o cartão
             da partilha sai sem título. --}}
        @hasSection('social_description')
            <meta property="og:title" content="@yield('social_description')">
        @endif
        @hasSection('social_image')
            <meta property="og:image" content="{{ url($__env->yieldContent('social_image')) }}">
        @endif

        <!-- Retirar -->
        <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />


        {{-- Natal. Liga-se a 1 de dezembro e desliga-se sozinho no dia de
             Reis, a par com o enfeite do menu — ver App\Support\Natal. --}}
        @if (\App\Support\Natal::aDecorrer())
        <script src="/js/snow.js"></script>
        <style>
            /* Os flocos não apanham cliques, e ganham um contorno ténue para
               se verem também sobre as secções brancas. */
            .floco-neve { pointer-events: none; text-shadow: 0 0 2px rgba(15, 58, 93, .45); }
        </style>
        <script>
            // A página é muito mais alta do que o ecrã. Sem position:fixed o
            // script posiciona os flocos em percentagem da altura total da
            // página, e eles caem muito acima da parte visível.
            snowStorm.usePositionFixed = true;
            snowStorm.className = 'floco-neve';
            snowStorm.zIndex = 40;
        </script>
        @endif

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles

        {{-- Cada página pode empurrar as suas meta tags para aqui com @push('meta') --}}
        @stack('meta')

    </head>

    <body class="font-sans text-gray-900 antialiased px-1 md:px-0">
        <x-menu/>

        <main>
            {{ $slot }}
        </main>

        <x-footer/>

        <!-- Retirar -->
        <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>

        @livewireScripts
    </body>
</html>
