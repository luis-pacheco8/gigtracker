@extends('layouts.app')

@section('title', 'Mapa & Estatísticas Ao Vivo')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

    <div class="space-y-8">
        {{-- Cabeçalho --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl">
            <h1 class="text-2xl md:text-3xl font-extrabold text-white">Mapa, Salas &amp; Festivais</h1>
            <p class="mt-1 text-sm text-gray-400">
                Explora todas as salas, edições de festivais e artistas que já viste ao vivo.
            </p>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-4">
                    <p class="text-xs uppercase tracking-wider text-gray-400">Salas Visitadas</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-white">{{ $venueStats->count() }}</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-4">
                    <p class="text-xs uppercase tracking-wider text-gray-400">Festivais</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-fuchsia-400">{{ $festivalStats->count() }}</p>
                </div>
            </div>
        </section>

        {{-- Mapa Interativo Leaflet / OpenStreetMap --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-5 shadow-xl space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-white">🗺️ Mapa dos Teus Concertos</h2>
                <div class="flex items-center gap-4 text-xs text-gray-400">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-violet-500"></span> Salas
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-fuchsia-500"></span> Festivais
                    </span>
                </div>
            </div>

            <div id="gigtracker-map"
                 data-markers="{{ json_encode($mapMarkers, JSON_UNESCAPED_UNICODE) }}"
                 class="h-[420px] w-full rounded-xl border border-white/10 z-0"></div>
        </section>

        {{-- Salas e Festivais lado a lado --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Salas Oficiais --}}
            <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 shadow-xl space-y-4">
                <h2 class="text-xl font-bold text-white">🏟️ Salas de Espetáculos</h2>

                @if ($venueStats->isNotEmpty() || $customVenueTickets->isNotEmpty())
                    <div class="space-y-2.5">
                        @foreach ($venueStats as $venue)
                            <a href="{{ route('locations.show', $venue['id']) }}"
                               class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#0B0813]/60 px-4 py-3 hover:border-violet-500/50 transition">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-white">{{ $venue['name'] }}</p>
                                    <p class="text-xs text-gray-400">{{ $venue['city'] }}</p>
                                </div>
                                <span class="shrink-0 rounded-full border border-violet-500/30 bg-violet-500/15 px-3 py-1 text-xs font-bold text-violet-300">
                                    {{ $venue['concerts_count'] }} {{ $venue['concerts_count'] === 1 ? 'concerto' : 'concertos' }}
                                </span>
                            </a>
                        @endforeach

                        @if ($customVenueTickets->isNotEmpty())
                            <details class="rounded-xl border border-white/10 bg-[#0B0813]/60 px-4 py-3">
                                <summary class="flex items-center justify-between gap-3 cursor-pointer list-none">
                                    <span class="font-bold text-violet-300">📌 Outros Recintos</span>
                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-0.5 text-xs font-semibold text-gray-300">
                                        {{ $customVenueTickets->count() }} {{ $customVenueTickets->count() === 1 ? 'concerto' : 'concertos' }} ▾
                                    </span>
                                </summary>
                                <div class="mt-3 space-y-2 border-t border-white/10 pt-3">
                                    @foreach ($customVenueTickets as $ticket)
                                        <a href="{{ route('events.show', $ticket->event) }}"
                                           class="flex items-center justify-between gap-3 rounded-lg px-2 py-1.5 hover:bg-white/5 transition">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-white">{{ $ticket->event->displayLocationName() }}</p>
                                                <p class="truncate text-xs text-gray-400">
                                                    {{ $ticket->event->artist->name }} @if ($ticket->event->title) · {{ $ticket->event->title }} @endif
                                                </p>
                                            </div>
                                            <span class="shrink-0 text-xs text-gray-400">{{ $ticket->event->event_date->format('d/m/Y') }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    </div>
                @else
                    <p class="text-sm text-gray-400">Ainda não visitaste salas no teu Passaporte.</p>
                @endif
            </section>

            {{-- Festivais Oficiais (Edições + Concertos) --}}
            <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 shadow-xl space-y-4">
                <h2 class="text-xl font-bold text-white">🎪 Festivais</h2>

                @if ($festivalStats->isNotEmpty() || $customFestivalTickets->isNotEmpty())
                    <div class="space-y-2.5">
                        @foreach ($festivalStats as $fest)
                            <a href="{{ route('locations.show', $fest['id']) }}"
                               class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#0B0813]/60 px-4 py-3 hover:border-fuchsia-500/50 transition">
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-white">{{ $fest['name'] }}</p>
                                    <p class="text-xs text-gray-400">
                                        {{ $fest['city'] }} · Anos: {{ implode(', ', $fest['years']) }}
                                    </p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <span class="inline-block rounded-full border border-fuchsia-500/30 bg-fuchsia-500/15 px-3 py-0.5 text-xs font-bold text-fuchsia-300">
                                        {{ $fest['editions_count'] }} {{ $fest['editions_count'] === 1 ? 'edição' : 'edições' }}
                                    </span>
                                    <p class="mt-1 text-[11px] text-gray-400">
                                        {{ $fest['concerts_count'] }} {{ $fest['concerts_count'] === 1 ? 'concerto' : 'concertos' }}
                                    </p>
                                </div>
                            </a>
                        @endforeach

                        @if ($customFestivalTickets->isNotEmpty())
                            <details class="rounded-xl border border-white/10 bg-[#0B0813]/60 px-4 py-3">
                                <summary class="flex items-center justify-between gap-3 cursor-pointer list-none">
                                    <span class="font-bold text-fuchsia-300">📌 Outros Festivais</span>
                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-0.5 text-xs font-semibold text-gray-300">
                                        {{ $customFestivalTickets->count() }} {{ $customFestivalTickets->count() === 1 ? 'concerto' : 'concertos' }} ▾
                                    </span>
                                </summary>
                                <div class="mt-3 space-y-2 border-t border-white/10 pt-3">
                                    @foreach ($customFestivalTickets as $ticket)
                                        <a href="{{ route('events.show', $ticket->event) }}"
                                           class="flex items-center justify-between gap-3 rounded-lg px-2 py-1.5 hover:bg-white/5 transition">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-white">{{ $ticket->event->displayLocationName() }}</p>
                                                <p class="truncate text-xs text-gray-400">
                                                    {{ $ticket->event->artist->name }} @if ($ticket->event->title) · {{ $ticket->event->title }} @endif
                                                </p>
                                            </div>
                                            <span class="shrink-0 text-xs text-gray-400">{{ $ticket->event->event_date->format('d/m/Y') }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                    </div>
                @else
                    <p class="text-sm text-gray-400">Ainda não registaste festivais no teu Passaporte.</p>
                @endif
            </section>
        </div>

        {{-- Artistas Vistos ao Vivo --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 shadow-xl space-y-4">
            <h2 class="text-xl font-bold text-white">🎤 Artistas Vistos ao Vivo</h2>

            @if ($artistStats->isNotEmpty())
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($artistStats as $artist)
                        <a href="{{ route('artists.show', $artist['id']) }}"
                           class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#0B0813]/60 p-4 hover:border-violet-500/50 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                @if ($artist['image_url'])
                                    <img src="{{ $artist['image_url'] }}" alt="{{ $artist['name'] }}" class="h-11 w-11 rounded-full object-cover shrink-0">
                                @else
                                    <div class="h-11 w-11 rounded-full bg-violet-600/20 flex items-center justify-center shrink-0">🎤</div>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-white">{{ $artist['name'] }}</p>
                                    @if ($artist['has_upcoming'])
                                        <p class="text-[11px] font-semibold text-emerald-300">🎟️ Próximo concerto agendado</p>
                                    @endif
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full bg-white/10 px-2.5 py-1 text-xs font-bold text-violet-300">
                                {{ $artist['times_seen'] }}x
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400">Ainda não tens artistas vistos ao vivo no Passaporte.</p>
            @endif
        </section>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        (function () {
            const mapEl = document.getElementById('gigtracker-map');
            if (!mapEl || typeof L === 'undefined') return;

            const markers = JSON.parse(mapEl.dataset.markers || '[]');
            const map = L.map(mapEl).setView([39.6, -8.0], 6);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; OpenStreetMap &copy; CARTO',
                maxZoom: 18
            }).addTo(map);

            const bounds = [];

            markers.forEach(m => {
                const color = m.type === 'festival' ? '#d946ef' : '#8b5cf6';
                const marker = L.circleMarker([m.lat, m.lng], {
                    radius: 9,
                    fillColor: color,
                    color: '#ffffff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.9
                }).addTo(map);

                const safeName = String(m.name).replace(/</g, '&lt;');
                const safeCity = String(m.city).replace(/</g, '&lt;');
                const safeSummary = String(m.summary).replace(/</g, '&lt;');

                marker.bindPopup(`
                    <div style="min-width:160px;font-family:sans-serif;">
                        <strong style="font-size:13px;">${safeName}</strong><br>
                        <span style="font-size:11px;color:#555;">${safeCity}</span><br>
                        <span style="font-size:11px;font-weight:700;color:#6d28d9;">${safeSummary}</span><br>
                        <a href="${m.url}" style="display:inline-block;margin-top:6px;font-size:11px;font-weight:700;color:#7c3aed;text-decoration:underline;">
                            Abrir página →
                        </a>
                    </div>
                `);

                bounds.push([m.lat, m.lng]);
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [45, 45], maxZoom: 11 });
            }
        })();
    </script>
@endsection
