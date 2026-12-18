<!DOCTYPE html>
<html lang="pt" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Início') — GigTracker</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">

    {{-- O Vite injeta automaticamente o Tailwind CSS e o JS do projeto --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0B0813] text-gray-100 antialiased flex flex-col">

    {{-- Barra de Navegação Principal --}}
    <header class="sticky top-0 z-50 border-b border-white/10 bg-[#0B0813]/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5">
            {{-- Marca / Logótipo --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 text-lg font-bold tracking-tight text-white">
                <img src="{{ asset('images/logo-icon.png') }}"
                     alt="GigTracker"
                     class="h-9 w-9 rounded-lg object-cover border border-violet-500/30">
                <span class="hidden sm:inline">Gig<span class="bg-gradient-to-r from-violet-400 to-fuchsia-400 bg-clip-text text-transparent">Tracker</span></span>
            </a>

            {{-- Barra de Pesquisa Global Única (UC03 — sempre visível) --}}
            <div class="relative flex-1 max-w-md" id="global-search-wrapper">
                <form method="GET" action="{{ route('search.index') }}" class="relative">
                    <input type="text"
                           name="q"
                           id="global-search-input"
                           value="{{ request('q') }}"
                           autocomplete="off"
                           data-suggest-url="{{ route('search.suggest') }}"
                           data-search-url="{{ route('search.index') }}"
                           placeholder="Pesquisar artistas, álbuns, concertos, salas..."
                           class="w-full rounded-xl border border-white/10 bg-[#151024] py-2 pl-4 pr-10 text-sm text-gray-100 placeholder-gray-500 focus:border-violet-500 focus:outline-none focus:ring-1 focus:ring-violet-500 transition">
                    <button type="submit"
                            aria-label="Pesquisar"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-violet-300 transition cursor-pointer">
                        🔍
                    </button>
                </form>

                {{-- Dropdown de sugestões em tempo real (preenchido via JS) --}}
                <div id="global-search-dropdown"
                     class="hidden absolute left-0 right-0 mt-2 max-h-[70vh] overflow-y-auto rounded-2xl border border-white/10 bg-[#151024] p-3 shadow-2xl z-50">
                </div>
            </div>

            {{-- Links de Navegação --}}
            <nav class="hidden lg:flex items-center gap-5 text-sm font-medium text-gray-300">
                <a href="{{ route('home') }}" class="hover:text-white transition">Início</a>
                <a href="{{ route('search.index') }}" class="hover:text-white transition">Explorar</a>
                @auth
                    <a href="{{ route('tickets.index') }}" class="hover:text-white transition">Passaporte</a>
                    <a href="{{ route('map.index') }}" class="hover:text-white transition">Mapa</a>
                @endauth
                <a href="#" class="hover:text-white transition">Wrapped</a>
                <a href="#" class="hover:text-white transition">Amigos</a>
            </nav>

            {{-- Ação Direita: muda dinamicamente consoante o estado da sessão --}}
            <div class="flex shrink-0 items-center gap-2.5">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-lg border border-fuchsia-500/40 bg-fuchsia-500/15 px-2.5 py-1.5 text-xs font-semibold text-fuchsia-300 hover:bg-fuchsia-500/25 transition">
                            Admin
                        </a>
                    @endif

                    <a href="{{ route('profile.show') }}"
                       class="hidden md:inline text-sm font-medium text-gray-200 hover:text-violet-300 transition">
                        {{ auth()->user()->name }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-gray-300 hover:bg-white/10 transition cursor-pointer">
                            Sair
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500 transition">
                        Entrar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Conteúdo específico de cada página --}}
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        @yield('content')
    </main>

    {{-- Rodapé --}}
    <footer class="border-t border-white/10 py-6 text-center text-xs text-gray-500">
        &copy; {{ date('Y') }} GigTracker — O teu passaporte digital de concertos
    </footer>

    {{-- Script do Dropdown da Pesquisa Global (debounce 350ms, sem @json inline) --}}
    <script>
        (function () {
            const input = document.getElementById('global-search-input');
            const dropdown = document.getElementById('global-search-dropdown');
            const wrapper = document.getElementById('global-search-wrapper');
            if (!input || !dropdown || !wrapper) return;

            let timer = null;

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function renderSection(title, itemsHtml) {
                if (!itemsHtml) return '';
                return `<div class="mb-3 last:mb-0">
                    <p class="px-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-violet-300">${title}</p>
                    <div class="space-y-1">${itemsHtml}</div>
                </div>`;
            }

            input.addEventListener('input', () => {
                const q = input.value.trim();
                clearTimeout(timer);

                if (q.length < 2) {
                    dropdown.classList.add('hidden');
                    dropdown.innerHTML = '';
                    return;
                }

                timer = setTimeout(async () => {
                    try {
                        const url = `${input.dataset.suggestUrl}?q=${encodeURIComponent(q)}`;
                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                        if (!res.ok) return;
                        const data = await res.json();

                        const searchBase = `${input.dataset.searchUrl}?q=${encodeURIComponent(q)}`;

                        const artistsHtml = (data.artists || []).map(a => {
                            const href = a.id ? `/artistas/${a.id}` : `/artistas/deezer/${encodeURIComponent(a.deezer_id)}`;
                            return `
                            <a href="${href}" class="flex items-center gap-3 rounded-lg px-2 py-1.5 hover:bg-white/5 transition">
                                ${a.image_url ? `<img src="${escapeHtml(a.image_url)}" class="h-8 w-8 rounded-full object-cover" alt="">` : '<div class="h-8 w-8 rounded-full bg-violet-600/30 flex items-center justify-center text-xs">🎤</div>'}
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-white">${escapeHtml(a.name)}</p>
                                    <p class="text-[11px] text-gray-400">Artista</p>
                                </div>
                            </a>
                        `;
                        }).join('');

                        const albumsHtml = (data.albums || []).map(al => {
                            const href = al.id ? `/albuns/${al.id}` : `/albuns/deezer/${encodeURIComponent(al.deezer_id)}`;
                            return `
                            <a href="${href}" class="flex items-center justify-between gap-3 rounded-lg px-2 py-1.5 hover:bg-white/5 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    ${al.cover_url ? `<img src="${escapeHtml(al.cover_url)}" class="h-8 w-8 rounded object-cover" alt="">` : '<div class="h-8 w-8 rounded bg-fuchsia-600/30 flex items-center justify-center text-xs">💿</div>'}
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-white">${escapeHtml(al.title)}</p>
                                        <p class="truncate text-[11px] text-gray-400">${escapeHtml(al.artist_name)}</p>
                                    </div>
                                </div>
                                ${al.avg_rating ? `<span class="shrink-0 text-xs font-bold text-amber-400">★ ${al.avg_rating}</span>` : ''}
                            </a>
                        `;
                        }).join('');

                        const eventsHtml = (data.events || []).map(ev => `
                            <a href="/concertos/${ev.id}" class="flex items-center justify-between gap-2 rounded-lg px-2 py-1.5 hover:bg-white/5 transition">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-white">${escapeHtml(ev.title)}</p>
                                    <p class="truncate text-[11px] text-gray-400">${escapeHtml(ev.artist_name)} · ${escapeHtml(ev.location_name)}</p>
                                </div>
                                <span class="shrink-0 text-[11px] text-fuchsia-300">${escapeHtml(ev.event_date)}</span>
                            </a>
                        `).join('');

                        const locationsHtml = (data.locations || []).map(loc => `
                            <a href="/locais/${loc.id}" class="flex items-center justify-between gap-2 rounded-lg px-2 py-1.5 hover:bg-white/5 transition">
                                <p class="truncate text-sm font-semibold text-white">${escapeHtml(loc.name)}</p>
                                <span class="shrink-0 text-[11px] text-gray-400">${escapeHtml(loc.city)}</span>
                            </a>
                        `).join('');

                        const friendsHtml = (data.friends || []).map(fr => `
                            <a href="${searchBase}#amigos" class="flex items-center gap-3 rounded-lg px-2 py-1.5 hover:bg-white/5 transition">
                                <div class="h-7 w-7 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center text-xs font-bold">
                                    ${escapeHtml(fr.name.charAt(0).toUpperCase())}
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-white">${escapeHtml(fr.name)}</p>
                                    <p class="truncate text-[11px] text-emerald-300">@${escapeHtml(fr.username || '')}</p>
                                </div>
                            </a>
                        `).join('');

                        const html =
                            renderSection('🎤 Artistas', artistsHtml) +
                            renderSection('💿 Álbuns', albumsHtml) +
                            renderSection('🎟️ Concertos', eventsHtml) +
                            renderSection('📍 Salas & Festivais', locationsHtml) +
                            renderSection('🤝 Os Teus Amigos', friendsHtml);

                        if (!html) {
                            dropdown.innerHTML = `<p class="px-2 py-3 text-center text-xs text-gray-400">Sem resultados para "${escapeHtml(q)}".</p>`;
                        } else {
                            dropdown.innerHTML = html + `
                                <div class="mt-2 border-t border-white/10 pt-2 text-center">
                                    <a href="${searchBase}" class="text-xs font-semibold text-violet-300 hover:text-violet-200">
                                        Ver todos os resultados para "${escapeHtml(q)}" →
                                    </a>
                                </div>`;
                        }

                        dropdown.classList.remove('hidden');
                    } catch (e) {
                        // Falha silenciosa na sugestão; o utilizador pode sempre carregar Enter
                    }
                }, 350);
            });

            document.addEventListener('click', (e) => {
                if (!wrapper.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        })();
    </script>
</body>
</html>
