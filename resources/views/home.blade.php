@extends('layouts.app')

@section('title', 'Início')

@section('content')
    <div class="space-y-8">
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-8 md:p-10 shadow-xl">
            <span class="inline-block rounded-full bg-violet-500/15 px-3 py-1 text-xs font-semibold text-violet-300 border border-violet-500/30">
                Sprint 2 · Base de Dados MySQL + OAuth 2.0 + Deezer API
            </span>

            <h1 class="mt-4 text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                O teu passaporte digital de concertos.
            </h1>

            <p class="mt-3 max-w-2xl text-gray-400">
                Regista os concertos onde estiveste, descobre setlists, explora o mapa musical e compara estatísticas com os teus amigos.
            </p>

            {{-- Estatísticas reais vindas da base de dados MySQL --}}
            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                    <p class="text-xs uppercase tracking-wider text-gray-400">Concertos Registados</p>
                    <p class="mt-2 text-3xl font-bold text-white">{{ $stats['events'] }}</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                    <p class="text-xs uppercase tracking-wider text-gray-400">Artistas no Catálogo</p>
                    <p class="mt-2 text-3xl font-bold text-violet-400">{{ $stats['artists'] }}</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                    <p class="text-xs uppercase tracking-wider text-gray-400">Cidades no Mapa</p>
                    <p class="mt-2 text-3xl font-bold text-fuchsia-400">{{ $stats['cities'] }}</p>
                </div>
            </div>
        </section>

        {{-- Próximos concertos reais vindos da tabela events --}}
        @if ($upcomingEvents->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-xl font-bold text-white">Próximos Concertos em Cartaz</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($upcomingEvents as $event)
                        <div class="rounded-2xl border border-white/10 bg-[#151024] p-6 flex flex-col justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-violet-400">
                                    {{ $event->artist->name }}
                                </p>
                                <h3 class="mt-1 text-lg font-bold text-white">{{ $event->title }}</h3>
                                <p class="mt-1 text-sm text-gray-400">
                                    {{ $event->location?->name ?? $event->custom_location_name }}
                                    @if ($event->location?->city)
                                        · {{ $event->location->city }}
                                    @endif
                                </p>
                            </div>
                            <p class="text-xs font-medium text-fuchsia-300">
                                📅 {{ $event->event_date->format('d/m/Y · H:i') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection