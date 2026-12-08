<x-guestLayout>
    <div class="min-h-screen flex flex-col space-y-4 sm:space-y-6 md:space-y-8">
        <!-- Hero section  -->
        {{-- Pelo imageUrl(): a coluna image guarda ano/mês/ficheiro e a
             pasta servida é public/stories, não public/images. --}}
        <div class="h-[520px] w-full bg-stone-100">
            <img src="{{ $story->imageUrl() }}" alt="{{ $story->title }}"
                 class="h-full w-full object-cover object-center">
        </div>

        <div class="max-w-md m-auto px-4 sm:px-0 sm:max-w-xl md:max-w-2xl lg:max-w-4xl xl:max-w-6xl xl:mx-20 2xl:max-w-full transition-all duration-75 ease-in-out">
            <div class="grid grid-flow-row gap-8 md:grid md:grid-cols-4 lg:grid-cols-9">
                <div class="space-y-6 md:col-span-3 lg:col-span-8">
                    <div class="font-black space-y-3 uppercase">
                        <strong class="inline-block text-base text-white bg-[#0083b3] pl-2 pt-2 pr-4 rounded-tr-full md:text-lg lg:text-xl 2xl:text-2xl">Notícias</strong>
                        <h1 class="text-xl md:text-2xl lg:text-4xl 2xl:text-5xl normal-case">{{ $story->title }}</h1>
                    </div>
                    <div class="lg:flex lg:flex-row lg:space-x-8">
                        {{-- Os endereços de partilha apontavam todos para #. --}}
                        @php
                            $partilhar = rawurlencode(url($story->link()));
                            $assunto = rawurlencode($story->title);
                        @endphp
                        <div class="hidden space-y-4 lg:flex lg:flex-col">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $partilhar }}"
                               target="_blank" rel="noopener" aria-label="Partilhar no Facebook">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-facebook fill-[#0083b3] shadow-2xl" viewBox="0 0 16 16">
                                    <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                                </svg>
                            </a>

                            <a href="https://wa.me/?text={{ $assunto }}%20{{ $partilhar }}"
                               target="_blank" rel="noopener" aria-label="Partilhar no WhatsApp">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-whatsapp fill-[#0083b3] shadow-2xl" viewBox="0 0 16 16">
                                    <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232" />
                                </svg>
                            </a>

                            <a href="https://twitter.com/intent/tweet?text={{ $assunto }}&url={{ $partilhar }}"
                               target="_blank" rel="noopener" aria-label="Partilhar no X">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-twitter-x fill-[#0083b3] shadow-2xl" viewBox="0 0 16 16">
                                    <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z" />
                                </svg>
                            </a>

                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $partilhar }}"
                               target="_blank" rel="noopener" aria-label="Partilhar no LinkedIn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-linkedin fill-[#0083b3] shadow-2xl" viewBox="0 0 16 16">
                                    <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z" />
                                </svg>
                            </a>

                            <a href="mailto:?subject={{ $assunto }}&body={{ $partilhar }}" aria-label="Enviar por email">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-envelope fill-[#0083b3] shadow-2xl" viewBox="0 0 16 16">
                                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                                </svg>
                            </a>
                        </div>

                        <div class="space-y-6">
                            @if ($story->subtitle)
                                <h2 class="text-base md:text-xl lg:text-2xl 2xl:text-3xl normal-case">{{ $story->subtitle }}</h2>
                            @endif

                            <p class="text-sm text-stone-500">{{ $story->displayDate() }}</p>

                            {{-- O texto vem de um textarea: as linhas em branco
                                 separam parágrafos, e sem isto saía tudo num só. --}}
                            @foreach (preg_split('/\n\s*\n/', trim((string) $story->summary), -1, PREG_SPLIT_NO_EMPTY) as $paragrafo)
                                <p class="leading-relaxed">{{ $paragrafo }}</p>
                            @endforeach

                            <div class="mt-6 flex items-center justify-end space-x-6">
                                <a href="{{ route('stories.index') }}" class="inline-flex items-center justify-center px-4 
                                py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white 
                                uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2
                                focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Voltar
                                </a>
                                {{-- O Editar aparecia a qualquer visitante, e a rota
                                     está atrás de sessão: era um link para o login. --}}
                                @auth
                                    <a href="/stories/{{$story->slug}}/edit" class="inline-block items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white 
                                        uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2
                                        focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150">
                                        Editar
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col space-y-6 md:col-span-1">
                    <div class="flex flex-row justify-between items-center">
                        <span class="font-black text-sm text-[#0083b3] uppercase">
                            {{ $story->categories->pluck('name')->join(', ') ?: 'Notícias' }}
                        </span>
                        <span class="w-8/12 h-0.5 md:w-3/12 bg-gray-500"></span>
                    </div>

                    {{-- Eram dois blocos de Lorem ipsum assinados "Jone Stone". --}}
                    @foreach ($others as $outra)
                        <a href="{{ $outra->link() }}" class="group flex flex-col items-center space-y-4">
                            <img src="{{ $outra->imageUrl() }}" alt=""
                                 class="h-40 w-full rounded object-cover object-center">
                            <div class="w-full flex flex-col space-y-2">
                                <span class="font-black text-sm text-gray-600 group-hover:text-[#0083b3]">{{ $outra->title }}</span>
                                <p class="text-sm text-gray-400">{{ $outra->displayDate() }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-guestLayout>