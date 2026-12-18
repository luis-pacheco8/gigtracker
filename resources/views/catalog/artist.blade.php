@extends('layouts.app')

@section('title', $artist->name)

@section('content')
    <div class="space-y-8">
        {{-- Cabeçalho do Artista --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl flex flex-col sm:flex-row items-center gap-6">
            @if ($artist->image_url)
                <img src="{{ $artist->image_url }}"
                     alt="{{ $artist->name }}"
                     class="h-32 w-32 rounded-full object-cover border-2 border-violet-500/40 shadow-xl shrink-0">
            @else
                <div class="h-32 w-32 rounded-full bg-violet-600/20 flex items-center justify-center text-5xl border-2 border-violet-500/40 shrink-0">
                    🎤
                </div>
            @endif

            <div class="text-center sm:text-left">
                <span class="inline-block rounded-full border border-violet-500/30 bg-violet-500/15 px-3 py-1 text-xs font-semibold text-violet-300">
                    Artista @if ($artist->genre) · {{ $artist->genre }} @endif
                </span>
                <h1 class="mt-3 text-3xl md:text-4xl font-extrabold text-white">{{ $artist->name }}</h1>
                <p class="mt-1 text-sm text-gray-400">
                    {{ $artist->albums->count() }} {{ $artist->albums->count() === 1 ? 'álbum no catálogo' : 'álbuns no catálogo' }}
                    · {{ $artist->events->count() }} {{ $artist->events->count() === 1 ? 'concerto registado' : 'concertos registados' }}
                </p>
            </div>
        </section>

        {{-- Discografia --}}
        @if ($artist->albums->isNotEmpty() || count($deezerAlbums) > 0)
            <section class="space-y-4">
                <h2 class="text-xl font-bold text-white">Discografia</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($artist->albums as $album)
                        <a href="{{ route('albums.show', $album) }}"
                           class="flex items-center gap-4 rounded-2xl border border-white/10 bg-[#151024] p-4 hover:border-violet-500/50 transition">
                            @if ($album->cover_url)
                                <img src="{{ $album->cover_url }}" alt="{{ $album->title }}" class="h-16 w-16 rounded-xl object-cover shrink-0">
                            @else
                                <div class="h-16 w-16 rounded-xl bg-fuchsia-600/20 flex items-center justify-center text-2xl shrink-0">💿</div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-bold text-white">{{ $album->title }}</p>
                                @if ($album->release_date)
                                    <p class="text-xs text-gray-400">{{ $album->release_date->format('Y') }}</p>
                                @endif
                                @if ($album->ratings_count > 0)
                                    <p class="mt-1 text-xs font-semibold">
                                        <span class="text-amber-400">★ {{ number_format((float) $album->ratings_avg_rating, 1) }}</span>
                                        <span class="font-normal text-gray-400">· {{ $album->ratings_count }} {{ $album->ratings_count === 1 ? 'voto' : 'votos' }}</span>
                                    </p>
                                @endif
                            </div>
                        </a>
                    @endforeach

                    @foreach ($deezerAlbums as $al)
                        <a href="{{ route('albums.deezer', $al['deezer_id']) }}"
                           class="flex items-center gap-4 rounded-2xl border border-white/10 bg-[#151024] p-4 hover:border-violet-500/50 transition">
                            @if ($al['cover_url'])
                                <img src="{{ $al['cover_url'] }}" alt="{{ $al['title'] }}" class="h-16 w-16 rounded-xl object-cover shrink-0">
                            @else
                                <div class="h-16 w-16 rounded-xl bg-violet-600/20 flex items-center justify-center text-2xl shrink-0">💿</div>
                            @endif
                            <div class="min-w-0">
                                <p class="truncate font-bold text-white">{{ $al['title'] }}</p>
                                @if ($al['release_date'])
                                    <p class="text-xs text-gray-400">{{ substr($al['release_date'], 0, 4) }}</p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Concertos Registados do Artista --}}
        @if ($artist->events->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-xl font-bold text-white">Concertos</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($artist->events as $event)
                        <a href="{{ route('events.show', $event) }}"
                           class="rounded-2xl border border-white/10 bg-[#151024] p-5 flex items-start justify-between gap-4 hover:border-violet-500/50 transition">
                            <div>
                                <p class="font-bold text-white">{{ $event->title ?? $artist->name }}</p>
                                <p class="mt-1 text-xs text-gray-400">
                                    📍 {{ $event->displayLocationName() ?: 'Local a anunciar' }}
                                    @if ($event->location?->city) · {{ $event->location->city }} @endif
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $event->event_date->isFuture() ? 'bg-emerald-500/20 text-emerald-300' : 'bg-white/10 text-gray-300' }}">
                                    {{ $event->event_date->isFuture() ? 'Futuro' : 'Passado' }}
                                </span>
                                <p class="mt-1 text-xs text-fuchsia-300">{{ $event->event_date->format('d/m/Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
