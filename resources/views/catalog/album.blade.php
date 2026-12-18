@extends('layouts.app')

@section('title', $album->title . ' — ' . ($album->artist->name ?? 'Álbum'))

@section('content')
    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        {{-- Cartão Principal do Álbum --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl">
            <div class="flex flex-col gap-6 md:flex-row md:items-center">
                @if ($album->cover_url)
                    <img src="{{ $album->cover_url }}"
                         alt="{{ $album->title }}"
                         class="h-44 w-44 md:h-52 md:w-52 rounded-2xl object-cover shadow-2xl border border-white/10 shrink-0">
                @else
                    <div class="h-44 w-44 md:h-52 md:w-52 rounded-2xl bg-violet-600/20 flex items-center justify-center text-6xl border border-white/10 shrink-0">
                        💿
                    </div>
                @endif

                <div class="flex-1 space-y-4">
                    <div>
                        <span class="inline-block rounded-full border border-fuchsia-500/30 bg-fuchsia-500/15 px-3 py-1 text-xs font-semibold text-fuchsia-300">
                            Álbum @if ($album->release_date) · {{ $album->release_date->format('Y') }} @endif
                        </span>
                        <h1 class="mt-3 text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                            {{ $album->title }}
                        </h1>
                        @if ($album->artist)
                            <a href="{{ route('artists.show', $album->artist) }}"
                               class="mt-1 inline-block text-lg font-semibold text-violet-300 hover:text-violet-200 transition">
                                {{ $album->artist->name }} →
                            </a>
                        @endif
                    </div>

                    {{-- Média Global da Comunidade (RF04) --}}
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="rounded-xl border border-amber-400/30 bg-amber-400/10 px-4 py-2.5">
                            @if ($ratingsCount > 0)
                                <span class="text-xl font-extrabold text-amber-400">★ {{ number_format($avgRating, 1) }}</span>
                                <span class="ml-2 text-xs text-gray-300">
                                    {{ $ratingsCount }} {{ $ratingsCount === 1 ? 'voto da comunidade' : 'votos da comunidade' }}
                                </span>
                            @else
                                <span class="text-sm font-medium text-gray-300">Ainda sem classificações da comunidade</span>
                            @endif
                        </div>

                        <a href="{{ $platformLink['url'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="rounded-xl border border-white/15 bg-[#0B0813]/80 px-4 py-2.5 text-sm font-semibold text-gray-200 hover:border-violet-500/50 hover:text-white transition">
                            🎧 {{ $platformLink['label'] }} ↗
                        </a>
                    </div>

                    {{-- Classificação 1 a 5 Estrelas (sem críticas textuais — UC04) --}}
                    <div class="border-t border-white/10 pt-4">
                        @auth
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                {{ $userRating ? "A tua classificação atual: {$userRating}★ (clica para alterar)" : 'Classifica este álbum (1 a 5 estrelas)' }}
                            </p>

                            <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                @for ($star = 1; $star <= 5; $star++)
                                    <form method="POST" action="{{ route('albums.rate', $album) }}">
                                        @csrf
                                        <input type="hidden" name="rating" value="{{ $star }}">
                                        <button type="submit"
                                                title="Classificar com {{ $star }} {{ $star === 1 ? 'estrela' : 'estrelas' }}"
                                                class="rounded-xl border px-3.5 py-2 text-sm font-bold transition cursor-pointer {{ $userRating && $star <= $userRating ? 'border-amber-400/60 bg-amber-400/20 text-amber-300' : 'border-white/10 bg-[#0B0813]/70 text-gray-400 hover:border-amber-400/50 hover:text-amber-300' }}">
                                            {{ $star }} ★
                                        </button>
                                    </form>
                                @endfor

                                @if ($userRating)
                                    <form method="POST" action="{{ route('albums.rate.destroy', $album) }}" class="ml-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 transition cursor-pointer">
                                            Remover voto
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <div class="flex flex-wrap items-center gap-3">
                                <p class="text-sm text-gray-400">Queres avaliar este álbum de 1 a 5 estrelas?</p>
                                <a href="{{ route('login') }}"
                                   class="rounded-lg bg-violet-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-violet-500 transition">
                                    Entrar com Google ou Spotify
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </section>

        {{-- Tracklist com Previews de 30 Segundos (Deezer API — acessível a Visitantes e Autenticados) --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 shadow-xl space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-xl font-bold text-white">Faixas</h2>
                <span id="now-playing-badge" class="hidden rounded-full border border-violet-500/40 bg-violet-500/15 px-3 py-1 text-xs font-semibold text-violet-200"></span>
            </div>

            @if (count($tracks) > 0)
                <audio id="album-preview-audio" class="hidden"></audio>

                <div class="divide-y divide-white/5">
                    @foreach ($tracks as $track)
                        @php
                            $mins = intdiv((int) $track['duration'], 60);
                            $secs = str_pad((string) ((int) $track['duration'] % 60), 2, '0', STR_PAD_LEFT);
                        @endphp
                        <div class="flex items-center justify-between gap-4 py-3 px-2 rounded-lg hover:bg-white/5 transition">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="w-6 text-right text-xs font-mono text-gray-500">{{ $track['number'] }}</span>
                                <p class="truncate text-sm font-medium text-gray-100">{{ $track['title'] }}</p>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <span class="text-xs font-mono text-gray-400">{{ $mins }}:{{ $secs }}</span>

                                @if (!empty($track['preview_url']))
                                    <button type="button"
                                            data-preview-url="{{ $track['preview_url'] }}"
                                            data-track-title="{{ $track['title'] }}"
                                            aria-label="Ouvir {{ $track['title'] }}"
                                            class="track-preview-btn rounded-lg border border-violet-500/40 bg-violet-500/15 px-3 py-1.5 text-xs font-bold text-violet-200 hover:bg-violet-500/30 transition cursor-pointer">
                                        ▶
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400">
                    Alinhamento de faixas indisponível.
                </p>
            @endif
        </section>
    </div>

    {{-- Leitor Inteligente de 1 Faixa de Cada Vez --}}
    <script>
        (function () {
            const audio = document.getElementById('album-preview-audio');
            const badge = document.getElementById('now-playing-badge');
            const buttons = document.querySelectorAll('.track-preview-btn');
            if (!audio || buttons.length === 0) return;

            let activeBtn = null;

            function resetButtons() {
                buttons.forEach(btn => {
                    btn.textContent = '▶';
                    btn.classList.remove('bg-fuchsia-600', 'text-white', 'border-fuchsia-400');
                });
                if (badge) {
                    badge.classList.add('hidden');
                    badge.textContent = '';
                }
                activeBtn = null;
            }

            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const url = btn.dataset.previewUrl;
                    const title = btn.dataset.trackTitle;

                    if (activeBtn === btn && !audio.paused) {
                        audio.pause();
                        resetButtons();
                        return;
                    }

                    resetButtons();
                    audio.src = url;
                    audio.play().then(() => {
                        activeBtn = btn;
                        btn.textContent = '⏸';
                        btn.classList.add('bg-fuchsia-600', 'text-white', 'border-fuchsia-400');
                        if (badge) {
                            badge.textContent = `A tocar: ${title}`;
                            badge.classList.remove('hidden');
                        }
                    }).catch(() => {
                        resetButtons();
                    });
                });
            });

            audio.addEventListener('ended', resetButtons);
        })();
    </script>
@endsection
