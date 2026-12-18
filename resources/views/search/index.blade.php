@extends('layouts.app')

@section('title', $query ? "Pesquisa: {$query}" : 'Explorar Catálogo')

@section('content')
    <div class="space-y-8">
        {{-- Cabeçalho da Pesquisa --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl">
            <span class="inline-block rounded-full border border-violet-500/30 bg-violet-500/15 px-3 py-1 text-xs font-semibold text-violet-300">
                Explorar
            </span>

            @if ($query !== '' && mb_strlen($query) >= 2)
                <h1 class="mt-3 text-2xl md:text-3xl font-extrabold text-white">
                    Resultados para <span class="text-violet-400">“{{ $query }}”</span>
                </h1>
            @else
                <h1 class="mt-3 text-2xl md:text-3xl font-extrabold text-white">
                    Explorar Música, Concertos e Salas
                </h1>
                <p class="mt-1 text-sm text-gray-400">
                    Procura artistas, álbuns, concertos, salas ou festivais.
                </p>
            @endif
        </section>

        {{-- Caso sem pesquisa ativa: mostra Álbuns avaliados pela comunidade --}}
        @if ($results === null)
            @if ($featuredAlbums->isNotEmpty())
                <section class="space-y-4">
                    <h2 class="text-xl font-bold text-white">💿 Álbuns em Destaque na Comunidade</h2>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($featuredAlbums as $album)
                            <a href="{{ route('albums.show', $album) }}"
                               class="flex items-center gap-4 rounded-2xl border border-white/10 bg-[#151024] p-4 hover:border-violet-500/50 transition">
                                @if ($album->cover_url)
                                    <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="h-16 w-16 rounded-xl object-cover shrink-0">
                                @else
                                    <div class="h-16 w-16 rounded-xl bg-violet-600/20 flex items-center justify-center text-2xl shrink-0">💿</div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-bold text-white">{{ $album->title }}</p>
                                    <p class="truncate text-xs text-gray-400">{{ $album->artist->name ?? 'Artista' }}</p>
                                    <p class="mt-1.5 text-xs font-semibold text-amber-400">
                                        @if ($album->ratings_count > 0)
                                            ★ {{ number_format((float) $album->ratings_avg_rating, 1) }}
                                            <span class="font-normal text-gray-400">· {{ $album->ratings_count }} {{ $album->ratings_count === 1 ? 'voto' : 'votos' }}</span>
                                        @else
                                            <span class="font-normal text-gray-500">Ainda sem classificações</span>
                                        @endif
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        @else
            @php
                $totalFound = count($results['artists'])
                    + count($results['albums'])
                    + count($results['events'])
                    + count($results['locations'])
                    + count($results['friends']);
            @endphp

            {{-- Fluxo Alternativo UC03 A1: Sem resultados --}}
            @if ($totalFound === 0)
                <section class="rounded-2xl border border-dashed border-white/15 bg-[#151024]/70 p-10 text-center space-y-2">
                    <p class="text-lg font-bold text-white">Sem resultados para “{{ $query }}”</p>
                    <p class="text-sm text-gray-400">
                        Tenta outro termo de pesquisa (ex.: Arctic Monkeys, Radiohead, NOS Alive, Porto).
                    </p>
                </section>
            @else
                {{-- 1. ARTISTAS --}}
                @if (count($results['artists']) > 0)
                    <section id="artistas" class="space-y-4">
                        <h2 class="text-xl font-bold text-white">🎤 Artistas</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($results['artists'] as $artist)
                                @php
                                    $artistHref = $artist['id']
                                        ? route('artists.show', $artist['id'])
                                        : route('artists.deezer', $artist['deezer_id']);
                                @endphp
                                <a href="{{ $artistHref }}"
                                   class="flex items-center gap-4 rounded-2xl border border-white/10 bg-[#151024] p-4 hover:border-violet-500/50 transition">
                                    @if ($artist['image_url'])
                                        <img src="{{ $artist['image_url'] }}" alt="{{ $artist['name'] }}" class="h-14 w-14 rounded-full object-cover shrink-0 border border-white/10">
                                    @else
                                        <div class="h-14 w-14 rounded-full bg-violet-600/20 flex items-center justify-center text-xl shrink-0">🎤</div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-white">{{ $artist['name'] }}</p>
                                        <p class="text-xs text-gray-400">{{ $artist['genre'] ?? 'Artista' }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- 2. ÁLBUNS --}}
                @if (count($results['albums']) > 0)
                    <section id="albuns" class="space-y-4">
                        <h2 class="text-xl font-bold text-white">💿 Álbuns</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($results['albums'] as $album)
                                @php
                                    $albumHref = $album['id']
                                        ? route('albums.show', $album['id'])
                                        : route('albums.deezer', $album['deezer_id']);
                                @endphp
                                <a href="{{ $albumHref }}"
                                   class="flex items-center gap-4 rounded-2xl border border-white/10 bg-[#151024] p-4 hover:border-fuchsia-500/50 transition">
                                    @if ($album['cover_url'])
                                        <img src="{{ $album['cover_url'] }}" alt="{{ $album['title'] }}" class="h-16 w-16 rounded-xl object-cover shrink-0">
                                    @else
                                        <div class="h-16 w-16 rounded-xl bg-fuchsia-600/20 flex items-center justify-center text-2xl shrink-0">💿</div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-bold text-white">{{ $album['title'] }}</p>
                                        <p class="truncate text-xs text-gray-400">{{ $album['artist_name'] }}</p>
                                        @if ($album['ratings_count'] > 0)
                                            <p class="mt-1.5 text-xs font-semibold">
                                                <span class="text-amber-400">★ {{ number_format((float) $album['avg_rating'], 1) }}</span>
                                                <span class="font-normal text-gray-400">· {{ $album['ratings_count'] }} {{ $album['ratings_count'] === 1 ? 'voto' : 'votos' }}</span>
                                            </p>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- 3. CONCERTOS --}}
                @if (count($results['events']) > 0)
                    <section id="concertos" class="space-y-4">
                        <h2 class="text-xl font-bold text-white">🎟️ Concertos</h2>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach ($results['events'] as $event)
                                <a href="{{ route('events.show', $event['id']) }}"
                                   class="rounded-2xl border border-white/10 bg-[#151024] p-5 flex items-start justify-between gap-4 hover:border-violet-500/50 transition">
                                    <div class="min-w-0">
                                        @if ($event['title'] !== $event['artist_name'])
                                            <p class="text-xs font-semibold uppercase tracking-wider text-violet-400">{{ $event['artist_name'] }}</p>
                                        @endif
                                        <p class="mt-1 font-bold text-white">{{ $event['title'] }}</p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            📍 {{ $event['location_name'] }}@if ($event['city']) · {{ $event['city'] }}@endif
                                        </p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $event['is_upcoming'] ? 'bg-emerald-500/20 text-emerald-300' : 'bg-white/10 text-gray-300' }}">
                                            {{ $event['is_upcoming'] ? 'Futuro' : 'Passado' }}
                                        </span>
                                        <p class="mt-1.5 text-xs text-fuchsia-300">{{ $event['event_date'] }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- 4. SALAS E FESTIVAIS --}}
                @if (count($results['locations']) > 0)
                    <section id="locais" class="space-y-4">
                        <h2 class="text-xl font-bold text-white">📍 Salas e Festivais</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($results['locations'] as $loc)
                                <a href="{{ route('locations.show', $loc['id']) }}"
                                   class="rounded-2xl border border-white/10 bg-[#151024] p-4 flex items-center justify-between gap-3 hover:border-violet-500/50 transition">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-bold uppercase tracking-wider {{ $loc['type'] === 'festival' ? 'text-fuchsia-300' : 'text-violet-300' }}">
                                            {{ $loc['type'] === 'festival' ? 'Festival' : 'Sala' }}
                                        </span>
                                        <p class="truncate font-bold text-white">{{ $loc['name'] }}</p>
                                        <p class="text-xs text-gray-400">{{ $loc['city'] }}</p>
                                    </div>
                                    <span class="shrink-0 rounded-lg bg-white/5 px-2.5 py-1 text-xs font-semibold text-gray-300">
                                        {{ $loc['events_count'] }} {{ $loc['events_count'] === 1 ? 'evento' : 'eventos' }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- 5. AMIGOS (Apenas visível para utilizadores autenticados e só amigos mútuos!) --}}
                @auth
                    @if (count($results['friends']) > 0)
                        <section id="amigos" class="space-y-4">
                            <h2 class="text-xl font-bold text-white">🤝 Os Teus Amigos</h2>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($results['friends'] as $friend)
                                    <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-[#151024] p-4">
                                        <div class="h-11 w-11 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($friend['name'], 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="truncate font-bold text-white">{{ $friend['name'] }}</p>
                                            <p class="truncate text-xs text-emerald-300">{{ '@' . ($friend['username'] ?? 'amigo') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endauth
            @endif
        @endif
    </div>
@endsection
