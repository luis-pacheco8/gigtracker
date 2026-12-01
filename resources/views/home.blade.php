@extends('layouts.app')

@section('title', 'Início')

@section('content')
    @auth
        {{-- DASHBOARD PESSOAL (apenas para utilizadores autenticados) --}}
        <div class="space-y-8">
            <section class="rounded-2xl border border-white/10 bg-[#151024] p-8 md:p-10 shadow-xl">
                <span class="inline-block rounded-full bg-violet-500/15 px-3 py-1 text-xs font-semibold text-violet-300 border border-violet-500/30">
                    O Teu Painel · {{ '@' . auth()->user()->username }}
                </span>

                <h1 class="mt-4 text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                    Olá, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-2 max-w-2xl text-gray-400">
                    Aqui está o resumo real do teu passaporte musical e da tua carteira de bilhetes.
                </p>

                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                        <p class="text-xs uppercase tracking-wider text-gray-400">Os Meus Bilhetes</p>
                        <p class="mt-2 text-3xl font-bold text-white">{{ $stats['tickets'] }}</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                        <p class="text-xs uppercase tracking-wider text-gray-400">Artistas no Passaporte</p>
                        <p class="mt-2 text-3xl font-bold text-violet-400">{{ $stats['artists'] }}</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                        <p class="text-xs uppercase tracking-wider text-gray-400">Cidades Visitadas</p>
                        <p class="mt-2 text-3xl font-bold text-fuchsia-400">{{ $stats['cities'] }}</p>
                    </div>
                </div>
            </section>

            <section class="space-y-4">
                <h2 class="text-xl font-bold text-white">Os Teus Próximos Concertos (Carteira)</h2>

                @if ($upcomingTickets->isNotEmpty())
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach ($upcomingTickets as $ticket)
                            <div class="rounded-2xl border border-white/10 bg-[#151024] p-6 flex flex-col justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-violet-400">
                                        {{ $ticket->event->artist->name }}
                                    </p>
                                    <h3 class="mt-1 text-lg font-bold text-white">{{ $ticket->event->title ?? $ticket->event->artist->name }}</h3>
                                    <p class="mt-1 text-sm text-gray-400">
                                        {{ $ticket->event->location?->name ?? $ticket->event->custom_location_name }}
                                        @if ($ticket->event->location?->city)
                                            · {{ $ticket->event->location->city }}
                                        @endif
                                    </p>
                                    @if ($ticket->seat_info)
                                        <p class="mt-2 text-xs text-gray-300">Lugar: {{ $ticket->seat_info }}</p>
                                    @endif
                                </div>
                                <p class="text-xs font-medium text-fuchsia-300">
                                    📅 {{ $ticket->event->event_date->format('d/m/Y · H:i') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-white/15 bg-[#151024]/60 p-8 text-center">
                        <p class="text-sm text-gray-400">Ainda não tens bilhetes futuros guardados na tua Carteira.</p>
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