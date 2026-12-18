@extends('layouts.app')

@section('title', 'Início')

@section('content')
    @auth
        {{-- DASHBOARD PESSOAL (apenas para utilizadores autenticados) --}}
        <div class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white">
                    Olá, {{ auth()->user()->name }}!
                </h1>
                <a href="{{ route('tickets.index') }}"
                   class="text-xs font-semibold text-violet-300 hover:text-violet-200 transition">
                    Gerir Carteira e Passaporte →
                </a>
            </div>

            <section class="space-y-6">
                @if ($upcomingTickets->isNotEmpty())
                    @php
                        $nextTicket = $upcomingTickets->first();
                        $nextArtist = $nextTicket->event->artist->name;
                        $nextTitle = $nextTicket->event->title ?? $nextArtist;
                        $nextPlace = $nextTicket->event->displayLocationName()
                            . ($nextTicket->event->location?->city ? ' · ' . $nextTicket->event->location->city : '');
                        $nextDate = $nextTicket->event->event_date->format('d/m/Y · H:i');
                        $nextSeat = $nextTicket->seat_info ?? '';
                        $nextUrl = route('events.show', $nextTicket->event);
                        $otherUpcoming = $upcomingTickets->slice(1);
                    @endphp

                    {{-- Cartão Unificado: Próximo Concerto + Countdown ao segundo --}}
                    <div id="home-countdown-box"
                         data-target-iso="{{ $nextTicket->event->event_date->toIso8601String() }}"
                         data-default-iso="{{ $nextTicket->event->event_date->toIso8601String() }}"
                         data-default-artist="{{ $nextArtist }}"
                         data-default-title="{{ $nextTitle }}"
                         data-default-place="{{ $nextPlace }}"
                         data-default-date="{{ $nextDate }}"
                         data-default-seat="{{ $nextSeat }}"
                         data-default-url="{{ $nextUrl }}"
                         class="rounded-2xl border border-violet-500/40 bg-gradient-to-r from-[#1b1133] via-[#161028] to-[#151024] p-6 md:p-8 shadow-xl space-y-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="space-y-1.5">
                                <span id="home-countdown-label" class="inline-block rounded-full bg-fuchsia-500/20 border border-fuchsia-500/40 px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-fuchsia-300">
                                    Próximo Concerto
                                </span>
                                <p id="home-countdown-artist" class="{{ $nextTicket->event->title ? '' : 'hidden' }} pt-1 text-xs font-semibold uppercase tracking-wider text-violet-300">
                                    {{ $nextArtist }}
                                </p>
                                <h2 id="home-countdown-title" class="text-2xl md:text-3xl font-extrabold text-white">
                                    {{ $nextTitle }}
                                </h2>
                                <p id="home-countdown-place" class="text-sm text-gray-300">
                                    📍 {{ $nextPlace }}
                                </p>
                                <p id="home-countdown-date" class="text-xs font-semibold text-fuchsia-300">
                                    📅 {{ $nextDate }}
                                </p>
                                <p id="home-countdown-seat" class="{{ $nextSeat ? '' : 'hidden' }} text-xs text-gray-300">
                                    Lugar: {{ $nextSeat }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button"
                                        id="home-countdown-reset"
                                        class="hidden rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-gray-200 hover:bg-white/10 transition cursor-pointer">
                                    Voltar ao mais próximo
                                </button>
                                <a id="home-countdown-link"
                                   href="{{ $nextUrl }}"
                                   class="rounded-lg border border-violet-500/40 bg-violet-500/15 px-3.5 py-1.5 text-xs font-semibold text-violet-200 hover:bg-violet-500/30 transition">
                                    Ver Concerto →
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-4 gap-3 text-center">
                            <div class="rounded-xl border border-white/10 bg-[#0B0813]/80 p-3.5">
                                <p id="home-cd-days" class="text-2xl md:text-3xl font-extrabold text-white font-mono">--</p>
                                <p class="mt-0.5 text-[11px] uppercase tracking-wider text-gray-400">Dias</p>
                            </div>
                            <div class="rounded-xl border border-white/10 bg-[#0B0813]/80 p-3.5">
                                <p id="home-cd-hours" class="text-2xl md:text-3xl font-extrabold text-violet-300 font-mono">--</p>
                                <p class="mt-0.5 text-[11px] uppercase tracking-wider text-gray-400">Horas</p>
                            </div>
                            <div class="rounded-xl border border-white/10 bg-[#0B0813]/80 p-3.5">
                                <p id="home-cd-mins" class="text-2xl md:text-3xl font-extrabold text-fuchsia-300 font-mono">--</p>
                                <p class="mt-0.5 text-[11px] uppercase tracking-wider text-gray-400">Min</p>
                            </div>
                            <div class="rounded-xl border border-white/10 bg-[#0B0813]/80 p-3.5">
                                <p id="home-cd-secs" class="text-2xl md:text-3xl font-extrabold text-emerald-300 font-mono">--</p>
                                <p class="mt-0.5 text-[11px] uppercase tracking-wider text-gray-400">Seg</p>
                            </div>
                        </div>
                    </div>

                    @if ($otherUpcoming->isNotEmpty())
                        <div class="space-y-3">
                            <h2 class="text-lg font-bold text-white">Outros Próximos Concertos</h2>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                @foreach ($otherUpcoming as $ticket)
                                    @php
                                        $tArtist = $ticket->event->artist->name;
                                        $tTitle = $ticket->event->title ?? $tArtist;
                                        $tPlace = $ticket->event->displayLocationName()
                                            . ($ticket->event->location?->city ? ' · ' . $ticket->event->location->city : '');
                                        $tDate = $ticket->event->event_date->format('d/m/Y · H:i');
                                        $tSeat = $ticket->seat_info ?? '';
                                        $tUrl = route('events.show', $ticket->event);
                                    @endphp
                                    <div class="rounded-2xl border border-white/10 bg-[#151024] p-5 flex flex-col justify-between gap-3">
                                        <div>
                                            @if ($ticket->event->title)
                                                <p class="text-xs font-semibold uppercase tracking-wider text-violet-400">{{ $tArtist }}</p>
                                            @endif
                                            <h3 class="mt-1 text-lg font-bold text-white">{{ $tTitle }}</h3>
                                            <p class="mt-1 text-sm text-gray-400">📍 {{ $tPlace }}</p>
                                            @if ($tSeat)
                                                <p class="mt-1.5 text-xs text-gray-300">Lugar: {{ $tSeat }}</p>
                                            @endif
                                        </div>
                                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-white/5">
                                            <p class="text-xs font-medium text-fuchsia-300">📅 {{ $tDate }}</p>
                                            <button type="button"
                                                    class="home-select-cd-btn rounded-lg border border-violet-500/30 bg-violet-500/10 px-2.5 py-1 text-[11px] font-semibold text-violet-200 hover:bg-violet-500/25 transition cursor-pointer"
                                                    data-iso="{{ $ticket->event->event_date->toIso8601String() }}"
                                                    data-artist="{{ $tArtist }}"
                                                    data-title="{{ $tTitle }}"
                                                    data-place="{{ $tPlace }}"
                                                    data-date="{{ $tDate }}"
                                                    data-seat="{{ $tSeat }}"
                                                    data-url="{{ $tUrl }}">
                                                ⏱ Ver Countdown
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <script>
                        (function () {
                            const box = document.getElementById('home-countdown-box');
                            if (!box) return;

                            const elDays = document.getElementById('home-cd-days');
                            const elHours = document.getElementById('home-cd-hours');
                            const elMins = document.getElementById('home-cd-mins');
                            const elSecs = document.getElementById('home-cd-secs');
                            const elArtist = document.getElementById('home-countdown-artist');
                            const elTitle = document.getElementById('home-countdown-title');
                            const elPlace = document.getElementById('home-countdown-place');
                            const elDate = document.getElementById('home-countdown-date');
                            const elSeat = document.getElementById('home-countdown-seat');
                            const elLink = document.getElementById('home-countdown-link');
                            const elLabel = document.getElementById('home-countdown-label');
                            const resetBtn = document.getElementById('home-countdown-reset');

                            let targetTime = new Date(box.dataset.targetIso).getTime();

                            function pad(n) {
                                return String(Math.max(0, n)).padStart(2, '0');
                            }

                            function setFeatured(data, isDefault) {
                                targetTime = new Date(data.iso).getTime();
                                elArtist.textContent = data.artist;
                                elArtist.classList.toggle('hidden', data.title === data.artist);
                                elTitle.textContent = data.title;
                                elPlace.textContent = `📍 ${data.place}`;
                                elDate.textContent = `📅 ${data.date}`;
                                elLink.href = data.url;
                                if (data.seat) {
                                    elSeat.textContent = `Lugar: ${data.seat}`;
                                    elSeat.classList.remove('hidden');
                                } else {
                                    elSeat.classList.add('hidden');
                                }
                                elLabel.textContent = isDefault ? 'Próximo Concerto' : 'Concerto Selecionado';
                                resetBtn.classList.toggle('hidden', isDefault);
                                tick();
                            }

                            function tick() {
                                const diff = targetTime - Date.now();
                                if (diff <= 0) {
                                    elDays.textContent = '00';
                                    elHours.textContent = '00';
                                    elMins.textContent = '00';
                                    elSecs.textContent = '00';
                                    return;
                                }
                                elDays.textContent = String(Math.floor(diff / 86400000)).padStart(2, '0');
                                elHours.textContent = pad(Math.floor((diff % 86400000) / 3600000));
                                elMins.textContent = pad(Math.floor((diff % 3600000) / 60000));
                                elSecs.textContent = pad(Math.floor((diff % 60000) / 1000));
                            }

                            document.querySelectorAll('.home-select-cd-btn').forEach(btn => {
                                btn.addEventListener('click', () => {
                                    setFeatured({
                                        iso: btn.dataset.iso,
                                        artist: btn.dataset.artist,
                                        title: btn.dataset.title,
                                        place: btn.dataset.place,
                                        date: btn.dataset.date,
                                        seat: btn.dataset.seat,
                                        url: btn.dataset.url,
                                    }, false);
                                    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                });
                            });

                            if (resetBtn) {
                                resetBtn.addEventListener('click', () => {
                                    setFeatured({
                                        iso: box.dataset.defaultIso,
                                        artist: box.dataset.defaultArtist,
                                        title: box.dataset.defaultTitle,
                                        place: box.dataset.defaultPlace,
                                        date: box.dataset.defaultDate,
                                        seat: box.dataset.defaultSeat,
                                        url: box.dataset.defaultUrl,
                                    }, true);
                                });
                            }

                            tick();
                            setInterval(tick, 1000);
                        })();
                    </script>
                @else
                    <div class="rounded-2xl border border-dashed border-white/15 bg-[#151024]/60 p-8 text-center">
                        <p class="text-sm text-gray-400">Sem próximos concertos agendados.</p>
                        <a href="{{ route('tickets.index') }}"
                           class="mt-4 inline-block rounded-xl bg-violet-600 px-4 py-2 text-xs font-bold text-white hover:bg-violet-500 transition">
                            + Adicionar Bilhete
                        </a>
                    </div>
                @endif
            </section>
        </div>
    @else
        {{-- LANDING PAGE PÚBLICA (Visitantes sem login) --}}
        <div class="space-y-10">
            <section class="rounded-2xl border border-white/10 bg-[#151024] p-8 md:p-12 shadow-xl text-center">
                <img src="{{ asset('images/logo-horizontal.png') }}"
                     alt="GigTracker"
                     class="mx-auto h-14 w-auto rounded-lg">

                <h1 class="mt-6 text-3xl md:text-5xl font-extrabold tracking-tight text-white">
                    O teu passaporte digital de concertos.
                </h1>

                <p class="mx-auto mt-4 max-w-2xl text-base text-gray-400">
                    Guarda os teus bilhetes num só sítio, regista cada concerto e festival a que foste, consulta setlists oficiais e compara o teu histórico musical com os teus amigos.
                </p>

                <div class="mt-8 flex justify-center">
                    <a href="{{ route('login') }}"
                       class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-7 py-3.5 text-sm font-bold text-white hover:opacity-90 transition shadow-lg">
                        Entrar com Google ou Spotify →
                    </a>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-[#151024] p-6">
                    <p class="text-sm font-bold text-violet-300">🎟️ Carteira &amp; Passaporte</p>
                    <p class="mt-2 text-xs text-gray-400 leading-relaxed">
                        Guarda bilhetes futuros e regista cada espetáculo assistido.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-[#151024] p-6">
                    <p class="text-sm font-bold text-fuchsia-300">🗺️ Mapa Interativo &amp; IA</p>
                    <p class="mt-2 text-xs text-gray-400 leading-relaxed">
                        Visualiza todas as salas e edições de festivais que já visitaste e descobre próximos concertos com o assistente de IA, Jukebot.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-[#151024] p-6">
                    <p class="text-sm font-bold text-emerald-300">🤝 Wrapped &amp; Match Musical</p>
                    <p class="mt-2 text-xs text-gray-400 leading-relaxed">
                        Desbloqueia resumos periódicos e liga-te a amigos por convite privado para comparar artistas e concertos em comum.
                    </p>
                </div>
            </section>
        </div>
    @endauth
@endsection
