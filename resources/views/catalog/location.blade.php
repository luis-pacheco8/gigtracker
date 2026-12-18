@extends('layouts.app')

@section('title', $location->name)

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        {{-- Cabeçalho da Sala ou Festival --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl space-y-4">
            <span class="inline-block rounded-full px-3 py-1 text-xs font-bold {{ $location->type === 'festival' ? 'bg-fuchsia-500/20 text-fuchsia-300 border border-fuchsia-500/30' : 'bg-violet-500/20 text-violet-300 border border-violet-500/30' }}">
                {{ $location->type === 'festival' ? 'Festival' : 'Sala de Espetáculos' }}
            </span>

            <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $location->name }}</h1>
            <p class="text-sm text-gray-400">
                📍 {{ $location->city }}, {{ $location->country }} · {{ $location->events->count() }} {{ $location->events->count() === 1 ? 'concerto' : 'concertos' }}
            </p>

            @if ($location->latitude !== null && $location->longitude !== null)
                <div id="location-mini-map"
                     data-lat="{{ $location->latitude }}"
                     data-lng="{{ $location->longitude }}"
                     data-name="{{ $location->name }}"
                     class="mt-4 h-60 w-full rounded-xl border border-white/10 z-0"></div>
            @endif
        </section>

        {{-- Lista de Concertos nesta Sala / Festival --}}
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-white">Concertos</h2>

            @if ($location->events->isNotEmpty())
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($location->events as $event)
                        <div class="rounded-2xl border border-white/10 bg-[#151024] p-5 flex flex-col justify-between gap-4 hover:border-violet-500/40 transition">
                            <div class="flex items-start justify-between gap-4">
                                <a href="{{ route('events.show', $event) }}" class="min-w-0 flex-1 group">
                                    @if ($event->title && $event->artist)
                                        <p class="text-xs font-semibold uppercase tracking-wider text-violet-400">{{ $event->artist->name }}</p>
                                    @endif
                                    <p class="mt-1 font-bold text-white group-hover:text-violet-300 transition">
                                        {{ $event->title ?? $event->artist->name }}
                                    </p>
                                </a>
                                <div class="shrink-0 text-right">
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $event->event_date->isFuture() ? 'bg-emerald-500/20 text-emerald-300' : 'bg-white/10 text-gray-300' }}">
                                        {{ $event->event_date->isFuture() ? 'Futuro' : 'Passado' }}
                                    </span>
                                    <p class="mt-1 text-xs text-fuchsia-300">{{ $event->event_date->format('d/m/Y') }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 border-t border-white/5 pt-3">
                                <a href="{{ route('events.show', $event) }}"
                                   class="text-xs font-semibold text-gray-400 hover:text-white transition">
                                    Ver detalhes e setlist →
                                </a>

                                @auth
                                    @if (in_array($event->id, $userEventIds, true))
                                        <span class="rounded-lg border border-emerald-500/40 bg-emerald-500/15 px-3 py-1 text-xs font-bold text-emerald-300">
                                            ✓ {{ $event->event_date->isFuture() ? 'Na Carteira' : 'No Passaporte' }}
                                        </span>
                                    @else
                                        <form method="POST" action="{{ route('events.attach', $event) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="rounded-lg border border-violet-500/40 bg-violet-500/15 px-3 py-1 text-xs font-bold text-violet-200 hover:bg-violet-500/30 transition cursor-pointer">
                                                + {{ $event->event_date->isFuture() ? 'Vou a este concerto' : 'Fui a este concerto' }}
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400">Ainda não existem concertos registados neste local.</p>
            @endif
        </section>
    </div>

    @if ($location->latitude !== null && $location->longitude !== null)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        <script>
            (function () {
                const el = document.getElementById('location-mini-map');
                if (!el || typeof L === 'undefined') return;
                const lat = parseFloat(el.dataset.lat);
                const lng = parseFloat(el.dataset.lng);
                const map = L.map(el).setView([lat, lng], 13);
                L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                    attribution: '&copy; OpenStreetMap &copy; CARTO',
                    maxZoom: 18
                }).addTo(map);
                L.circleMarker([lat, lng], {
                    radius: 10,
                    fillColor: '#8b5cf6',
                    color: '#ffffff',
                    weight: 2,
                    fillOpacity: 0.9
                }).addTo(map).bindPopup(el.dataset.name).openPopup();
            })();
        </script>
    @endif
@endsection
