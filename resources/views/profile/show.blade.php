@extends('layouts.app')

@section('title', 'O Meu Perfil')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">

        {{-- Mensagem de sucesso após gravar --}}
        @if (session('status'))
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        {{-- 1. Cartão de Cabeçalho do Perfil --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}"
                         alt="{{ $user->name }}"
                         class="h-20 w-20 rounded-full object-cover border-2 border-violet-500/60">
                @else
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-violet-600 to-fuchsia-500 text-2xl font-bold text-white">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div class="flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-extrabold text-white">{{ $user->name }}</h1>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold uppercase {{ $user->role === 'admin' ? 'bg-fuchsia-500/20 text-fuchsia-300 border border-fuchsia-500/40' : 'bg-violet-500/20 text-violet-300 border border-violet-500/40' }}">
                            {{ $user->role }}
                        </span>
                    </div>
                    <p class="text-sm text-violet-300">{{ '@' . $user->username }} · via {{ ucfirst($user->oauth_provider) }}</p>
                    <p class="mt-1 text-xs text-gray-400">{{ $user->email }}</p>
                </div>
            </div>

            {{-- Estatísticas reais vindas do MySQL --}}
            <div class="mt-6 grid grid-cols-3 gap-3 border-t border-white/10 pt-5 text-center">
                <div class="rounded-xl bg-[#0B0813]/70 p-3 border border-white/5">
                    <p class="text-2xl font-bold text-white">{{ $stats['tickets'] }}</p>
                    <p class="text-xs text-gray-400">Bilhetes</p>
                </div>
                <div class="rounded-xl bg-[#0B0813]/70 p-3 border border-white/5">
                    <p class="text-2xl font-bold text-violet-400">{{ $stats['ratings'] }}</p>
                    <p class="text-xs text-gray-400">Álbuns Avaliados</p>
                </div>
                <div class="rounded-xl bg-[#0B0813]/70 p-3 border border-white/5">
                    <p class="text-2xl font-bold text-fuchsia-400">{{ $stats['friends'] }}</p>
                    <p class="text-xs text-gray-400">Amigos</p>
                </div>
            </div>
        </section>

        {{-- 2. Cartão da Música em Destaque (30s via API Deezer + Pesquisa Instantânea) --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl space-y-5">
            <div>
                <h2 class="text-lg font-bold text-white">Música em Destaque (Preview 30s)</h2>
                <p class="mt-1 text-xs text-gray-400">
                    Destaca uma faixa no teu perfil musical com pré-escuta de 30 segundos via Deezer.
                </p>
            </div>

            @if ($user->featured_track_title)
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 rounded-xl border border-violet-500/30 bg-[#0B0813]/80 p-4">
                    @if ($user->featured_track_cover_url)
                        <img src="{{ $user->featured_track_cover_url }}"
                             alt="{{ $user->featured_track_title }}"
                             class="h-16 w-16 rounded-lg object-cover border border-white/10">
                    @else
                        <div class="flex h-16 w-16 items-center justify-center rounded-lg bg-violet-600/20 text-violet-300 font-bold">
                            ♪
                        </div>
                    @endif

                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-white truncate">{{ $user->featured_track_title }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $user->featured_track_artist }}</p>

                        @if ($user->featured_track_preview_url)
                            <audio controls class="mt-2 h-8 w-full max-w-sm">
                                <source src="{{ $user->featured_track_preview_url }}" type="audio/mpeg">
                            </audio>
                        @else
                            <p class="mt-2 text-[11px] text-amber-300">
                                Clica em "Mudar música" para ativar o áudio de 30 segundos.
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col gap-2 shrink-0 sm:w-44">
                        @if ($platformLink)
                            <a href="{{ $platformLink['url'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="rounded-xl border border-violet-500/40 bg-violet-500/15 px-4 py-2 text-xs font-semibold text-violet-200 hover:bg-violet-500/30 transition text-center">
                                {{ $platformLink['label'] }} ↗
                            </a>
                        @endif

                        <button type="button"
                                onclick="const p = document.getElementById('deezer-search-panel'); p.classList.toggle('hidden'); if (!p.classList.contains('hidden')) document.getElementById('deezer-search-input').focus();"
                                class="rounded-xl border border-white/15 bg-white/5 px-4 py-2 text-xs font-semibold text-gray-300 hover:bg-white/10 hover:text-white transition cursor-pointer">
                            ✎ Mudar música
                        </button>
                    </div>
                </div>
            @endif

            <div id="deezer-search-panel" class="space-y-3 {{ $user->featured_track_title ? 'hidden' : '' }}">
                <input id="deezer-search-input"
                       type="text"
                       autocomplete="off"
                       data-search-url="{{ route('profile.track.search') }}"
                       placeholder="Escreve o nome da música ou artista (ex: R U Mine, Radiohead)..."
                       class="w-full rounded-xl border border-white/15 bg-[#0B0813] px-4 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">

                <div id="deezer-results" class="space-y-2"></div>
            </div>

            <form id="select-track-form" method="POST" action="{{ route('profile.track.update') }}" class="hidden">
                @csrf
                <input type="hidden" name="featured_track_title" id="track-input-title">
                <input type="hidden" name="featured_track_artist" id="track-input-artist">
                <input type="hidden" name="featured_track_cover_url" id="track-input-cover">
                <input type="hidden" name="featured_track_preview_url" id="track-input-preview">
            </form>
        </section>

        {{-- 3. Formulário de Edição de Dados do Perfil --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl">
            <h2 class="text-lg font-bold text-white">Editar Dados do Perfil</h2>
            <p class="mt-1 text-xs text-gray-400">
                Personaliza o teu @username, biografia e plataforma de streaming preferida.
            </p>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-300">Nome</label>
                        <input id="name" name="name" type="text"
                               value="{{ old('name', $user->name) }}"
                               class="mt-1.5 w-full rounded-xl border border-white/15 bg-[#0B0813] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-gray-300">Username (@)</label>
                        <input id="username" name="username" type="text"
                               value="{{ old('username', $user->username) }}"
                               class="mt-1.5 w-full rounded-xl border border-white/15 bg-[#0B0813] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                        @error('username')
                            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-xs font-semibold uppercase tracking-wider text-gray-300">Biografia (máx. 280 caracteres)</label>
                    <textarea id="bio" name="bio" rows="3"
                              class="mt-1.5 w-full rounded-xl border border-white/15 bg-[#0B0813] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="preferred_platform" class="block text-xs font-semibold uppercase tracking-wider text-gray-300">Plataforma de Streaming Preferida</label>
                    <select id="preferred_platform" name="preferred_platform"
                            class="mt-1.5 w-full rounded-xl border border-white/15 bg-[#0B0813] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                        @foreach([
                            'spotify' => 'Spotify',
                            'apple_music' => 'Apple Music',
                            'deezer' => 'Deezer',
                            'youtube_music' => 'YouTube Music',
                        ] as $key => $label)
                            <option value="{{ $key }}" @selected(old('preferred_platform', $user->preferred_platform) === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('preferred_platform')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-6 py-2.5 text-sm font-semibold text-white hover:opacity-90 transition cursor-pointer">
                        Guardar Alterações
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        (() => {
            const input = document.getElementById('deezer-search-input');
            const resultsBox = document.getElementById('deezer-results');
            if (!input || !resultsBox) return;

            const searchUrl = input.dataset.searchUrl;
            let debounceTimer = null;
            let lastRequestId = 0;

            input.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                const q = input.value.trim();

                if (q.length < 2) {
                    resultsBox.innerHTML = '';
                    return;
                }

                resultsBox.innerHTML = '<p class="text-xs text-gray-400">A pesquisar na Deezer...</p>';

                debounceTimer = setTimeout(async () => {
                    const reqId = ++lastRequestId;
                    try {
                        const res = await fetch(`${searchUrl}?q=${encodeURIComponent(q)}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        const tracks = await res.json();

                        if (reqId !== lastRequestId) return;

                        resultsBox.innerHTML = '';

                        if (!tracks.length) {
                            const empty = document.createElement('p');
                            empty.className = 'text-xs text-gray-400';
                            empty.textContent = `Nenhuma música encontrada para "${q}".`;
                            resultsBox.appendChild(empty);
                            return;
                        }

                        tracks.forEach((track) => {
                            const row = document.createElement('div');
                            row.className = 'flex flex-col sm:flex-row sm:items-center gap-3 rounded-xl border border-white/10 bg-[#0B0813]/70 p-3';

                            if (track.cover_url) {
                                const img = document.createElement('img');
                                img.src = track.cover_url;
                                img.alt = track.title;
                                img.className = 'h-12 w-12 rounded-lg object-cover shrink-0';
                                row.appendChild(img);
                            }

                            const info = document.createElement('div');
                            info.className = 'flex-1 min-w-0';
                            const titleEl = document.createElement('p');
                            titleEl.className = 'text-sm font-semibold text-white truncate';
                            titleEl.textContent = track.title;
                            const artistEl = document.createElement('p');
                            artistEl.className = 'text-xs text-gray-400 truncate';
                            artistEl.textContent = track.artist;
                            info.append(titleEl, artistEl);
                            row.appendChild(info);

                            if (track.preview_url) {
                                const audio = document.createElement('audio');
                                audio.controls = true;
                                audio.className = 'h-8 w-44 shrink-0';
                                audio.src = track.preview_url;
                                row.appendChild(audio);
                            }

                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.textContent = 'Escolher';
                            btn.className = 'rounded-lg bg-fuchsia-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-fuchsia-500 transition cursor-pointer shrink-0';
                            btn.addEventListener('click', () => {
                                document.getElementById('track-input-title').value = track.title || '';
                                document.getElementById('track-input-artist').value = track.artist || '';
                                document.getElementById('track-input-cover').value = track.cover_url || '';
                                document.getElementById('track-input-preview').value = track.preview_url || '';
                                document.getElementById('select-track-form').submit();
                            });
                            row.appendChild(btn);

                            resultsBox.appendChild(row);
                        });
                    } catch {
                        resultsBox.innerHTML = '<p class="text-xs text-rose-400">Erro ao contactar a API da Deezer.</p>';
                    }
                }, 350);
            });
        })();
    </script>
@endsection