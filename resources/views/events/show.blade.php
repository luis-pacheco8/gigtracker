@extends('layouts.app')

@section('title', ($event->title ?? $event->artist->name ?? 'Concerto'))

@section('content')
    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Cartão Principal do Concerto --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="inline-block rounded-full px-3 py-1 text-xs font-bold {{ $event->event_date->isFuture() ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-white/10 text-gray-300 border border-white/10' }}">
                        {{ $event->event_date->isFuture() ? 'Próximo Concerto' : 'Concerto Realizado' }}
                    </span>

                    <h1 class="mt-3 text-3xl md:text-4xl font-extrabold text-white">
                        {{ $event->title ?? $event->artist->name }}
                    </h1>

                    @if ($event->artist)
                        <a href="{{ route('artists.show', $event->artist) }}"
                           class="mt-1 inline-block text-lg font-semibold text-violet-300 hover:text-violet-200 transition">
                            {{ $event->artist->name }} →
                        </a>
                    @endif

                    <p class="mt-3 text-sm text-gray-300">
                        📍 {{ $event->displayLocationName() ?: 'Local a anunciar' }}
                        @if ($event->location?->city) · {{ $event->location->city }} @endif
                        <span class="mx-2 text-gray-600">|</span>
                        📅 {{ $event->event_date->format('d/m/Y · H:i') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="rounded-xl border border-amber-400/30 bg-amber-400/10 px-4 py-2.5">
                        @if ($votesCount > 0)
                            <span class="text-xl font-extrabold text-amber-400">★ {{ number_format($avgRating, 1) }}</span>
                            <span class="ml-2 text-xs text-gray-300">
                                {{ $votesCount }} {{ $votesCount === 1 ? 'voto' : 'votos' }}
                            </span>
                        @else
                            <span class="text-xs font-medium text-gray-300">Ainda sem classificações</span>
                        @endif
                    </div>

                    @auth
                        @if ($userTicket)
                            <a href="{{ route('tickets.index') }}"
                               class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-2.5 text-sm font-bold text-emerald-300 hover:bg-emerald-500/25 transition">
                                ✓ {{ $event->event_date->isFuture() ? 'Na tua Carteira' : 'No teu Passaporte' }}
                            </a>
                        @else
                            <form method="POST" action="{{ route('events.attach', $event) }}">
                                @csrf
                                <button type="submit"
                                        class="rounded-xl border border-violet-500/40 bg-violet-500/15 px-4 py-2.5 text-sm font-bold text-violet-200 hover:bg-violet-500/30 transition cursor-pointer">
                                    + Adicionar Bilhete
                                </button>
                            </form>
                        @endif
                    @endauth

                    @if ($event->event_date->isFuture() && $event->ticket_url)
                        <a href="{{ $event->ticket_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-5 py-2.5 text-sm font-bold text-white hover:opacity-90 transition">
                            🎟️ Comprar Bilhete ↗
                        </a>
                    @endif
                </div>
            </div>

            {{-- Classificação 1–5★ para quem tem este concerto passado no Passaporte --}}
            @if ($userTicket && ! $event->event_date->isFuture())
                <div class="border-t border-white/10 pt-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                        {{ $userTicket->rating ? "A tua classificação: {$userTicket->rating}★" : 'Classifica este concerto (1 a 5 estrelas)' }}
                    </p>
                    <div class="mt-2.5 flex flex-wrap items-center gap-2">
                        @for ($star = 1; $star <= 5; $star++)
                            <form method="POST" action="{{ route('tickets.rate', $userTicket) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="rating" value="{{ $star }}">
                                <button type="submit"
                                        class="rounded-xl border px-3.5 py-1.5 text-xs font-bold transition cursor-pointer {{ $userTicket->rating && $star <= $userTicket->rating ? 'border-amber-400/60 bg-amber-400/20 text-amber-300' : 'border-white/10 bg-[#0B0813]/70 text-gray-400 hover:border-amber-400/50 hover:text-amber-300' }}">
                                    {{ $star }} ★
                                </button>
                            </form>
                        @endfor

                        @if ($userTicket->rating)
                            <form method="POST" action="{{ route('tickets.rate', $userTicket) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="rating" value="">
                                <button type="submit"
                                        class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 transition cursor-pointer">
                                    Remover
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        {{-- Setlist do Concerto --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-white">🎵 Setlist ({{ count($tracks) }} {{ count($tracks) === 1 ? 'música' : 'músicas' }})</h2>
            </div>

            @if (count($tracks) > 0)
                <div class="divide-y divide-white/5">
                    @foreach ($tracks as $idx => $track)
                        <div class="flex items-center justify-between gap-4 py-3 px-2 rounded-lg hover:bg-white/5 transition">
                            <div class="flex items-center gap-4 min-w-0">
                                <span class="w-6 text-right text-xs font-mono text-gray-500">{{ $idx + 1 }}</span>
                                <p class="truncate text-sm font-medium text-gray-100">{{ $track['title'] }}</p>
                            </div>
                            <a href="{{ $track['link']['url'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="shrink-0 rounded-lg border border-white/15 px-3 py-1 text-xs font-semibold text-gray-300 hover:border-violet-500/50 hover:text-white transition">
                                Ouvir ↗
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400">
                    Ainda não existe setlist registada para este concerto.
                </p>

                @auth
                    @if (! $event->event_date->isFuture())
                        <form method="POST" action="{{ route('events.setlist.store', $event) }}" class="mt-4 space-y-3 border-t border-white/10 pt-4">
                            @csrf
                            <label for="tracks_text" class="block text-xs font-semibold uppercase tracking-wider text-violet-300">
                                Adicionar músicas tocadas (uma música por linha)
                            </label>
                            <textarea id="tracks_text"
                                      name="tracks_text"
                                      rows="6"
                                      required
                                      placeholder="Do I Wanna Know?&#10;R U Mine?&#10;505"
                                      class="w-full rounded-xl border border-white/10 bg-[#0B0813] p-3 text-sm text-white placeholder-gray-500 focus:border-violet-500 focus:outline-none"></textarea>
                            <button type="submit"
                                    class="rounded-xl bg-violet-600 px-4 py-2 text-xs font-bold text-white hover:bg-violet-500 transition cursor-pointer">
                                Guardar Setlist
                            </button>
                        </form>
                    @endif
                @endauth
            @endif
        </section>
    </div>
@endsection
