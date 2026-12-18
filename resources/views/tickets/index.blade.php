@extends('layouts.app')

@section('title', 'Carteira de Bilhetes & Passaporte')

@section('content')
    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-200 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Cabeçalho --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 md:p-8 shadow-xl space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-white">Carteira &amp; Passaporte</h1>
                    <p class="mt-1 text-sm text-gray-400">
                        Guarda os teus bilhetes futuros em segurança e acompanha todos os concertos a que já foste.
                    </p>
                </div>

                <button type="button"
                        id="toggle-ticket-form-btn"
                        class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-5 py-2.5 text-sm font-bold text-white hover:opacity-90 transition shadow-lg cursor-pointer">
                    + Adicionar Bilhete
                </button>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-4">
                    <p class="text-xs uppercase tracking-wider text-gray-400">Na Carteira (Futuros)</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-white">{{ $passportStats['upcoming'] }}</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-4">
                    <p class="text-xs uppercase tracking-wider text-gray-400">Concertos Assistidos</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-violet-400">{{ $passportStats['attended'] }}</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-4">
                    <p class="text-xs uppercase tracking-wider text-gray-400">Artistas Vistos ao Vivo</p>
                    <p class="mt-1.5 text-2xl font-extrabold text-fuchsia-400">{{ $passportStats['artists'] }}</p>
                </div>
            </div>
        </section>

        {{-- Formulário de Novo Bilhete / Concerto --}}
        <section id="ticket-form-section"
                 class="{{ $errors->any() ? '' : 'hidden' }} rounded-2xl border border-violet-500/30 bg-[#151024] p-6 md:p-8 shadow-xl">
            <h2 class="text-lg font-bold text-white">Guardar Bilhete ou Concerto</h2>

            <form method="POST"
                  action="{{ route('tickets.store') }}"
                  enctype="multipart/form-data"
                  class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                @csrf

                <div>
                    <label for="artist_name" class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Artista / Banda *
                    </label>
                    <input type="text"
                           id="artist_name"
                           name="artist_name"
                           list="artists-datalist"
                           value="{{ old('artist_name') }}"
                           required
                           placeholder="Ex.: Arctic Monkeys"
                           class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#0B0813] px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:border-violet-500 focus:outline-none">
                    <datalist id="artists-datalist">
                        @foreach ($artists as $artist)
                            <option value="{{ $artist->name }}"></option>
                        @endforeach
                    </datalist>
                    <p id="festival-artists-hint" class="hidden mt-1 text-[11px] text-fuchsia-300">
                        Em festivais, podes separar vários artistas por vírgula (ex.: Arctic Monkeys, Radiohead).
                    </p>
                </div>

                <div>
                    <label for="event_title" class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Nome do Concerto / Digressão (Opcional)
                    </label>
                    <input type="text"
                           id="event_title"
                           name="event_title"
                           value="{{ old('event_title') }}"
                           placeholder="Ex.: The Car Tour"
                           class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#0B0813] px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:border-violet-500 focus:outline-none">
                </div>

                <div>
                    <label for="event_date" class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Data e Hora *
                    </label>
                    <input type="datetime-local"
                           id="event_date"
                           name="event_date"
                           value="{{ old('event_date') }}"
                           required
                           class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#0B0813] px-4 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>

                <div>
                    <label for="location_choice" class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Recinto ou Festival *
                    </label>
                    <select id="location_choice"
                            name="location_choice"
                            required
                            class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#0B0813] px-4 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                        <option value="" disabled {{ old('location_choice') ? '' : 'selected' }}>Seleciona um recinto ou festival...</option>
                        <optgroup label="Salas e Recintos">
                            @foreach ($locations->where('type', 'venue') as $loc)
                                <option value="{{ $loc->id }}" {{ old('location_choice') == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }} ({{ $loc->city }})
                                </option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Festivais">
                            @foreach ($locations->where('type', 'festival') as $loc)
                                <option value="{{ $loc->id }}" data-is-festival="1" {{ old('location_choice') == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }} ({{ $loc->city }})
                                </option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Outro Local">
                            <option value="outro_venue" {{ old('location_choice') === 'outro_venue' ? 'selected' : '' }}>
                                📌 Outro Recinto (manual)
                            </option>
                            <option value="outro_festival" data-is-festival="1" {{ old('location_choice') === 'outro_festival' ? 'selected' : '' }}>
                                📌 Outro Festival (manual)
                            </option>
                        </optgroup>
                    </select>
                </div>

                <div id="custom-location-wrapper" class="{{ in_array(old('location_choice'), ['outro_venue', 'outro_festival'], true) ? '' : 'hidden' }} md:col-span-2">
                    <label for="custom_location_name" class="block text-xs font-semibold uppercase tracking-wider text-violet-300">
                        Nome do Recinto ou Festa Local *
                    </label>
                    <input type="text"
                           id="custom_location_name"
                           name="custom_location_name"
                           value="{{ old('custom_location_name') }}"
                           placeholder="Ex.: Auditório Municipal de Gaia"
                           class="mt-1.5 w-full rounded-xl border border-violet-500/40 bg-[#0B0813] px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:border-violet-400 focus:outline-none">
                </div>

                <div>
                    <label for="seat_info" class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Zona / Lugar (Opcional)
                    </label>
                    <input type="text"
                           id="seat_info"
                           name="seat_info"
                           value="{{ old('seat_info') }}"
                           placeholder="Ex.: Plateia em Pé · Porta 4"
                           class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#0B0813] px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:border-violet-500 focus:outline-none">
                </div>

                <div>
                    <label for="ticket_file" class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Ficheiro do Bilhete — PDF ou Imagem (Opcional, máx. 10 MB)
                    </label>
                    <input type="file"
                           id="ticket_file"
                           name="ticket_file"
                           accept=".pdf,.jpg,.jpeg,.png,.webp"
                           class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#0B0813] px-3 py-2 text-xs text-gray-300 file:mr-3 file:rounded-lg file:border-0 file:bg-violet-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-violet-500">
                    <p class="mt-1 text-[11px] text-gray-500">O ficheiro do bilhete é sempre estritamente privado — só tu tens acesso.</p>
                </div>

                <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-4">
                    <label class="inline-flex items-center gap-2.5 text-sm text-gray-300 cursor-pointer">
                        <input type="checkbox"
                               name="is_public"
                               value="1"
                               {{ old('is_public', '1') ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-white/20 bg-[#0B0813] text-violet-600 focus:ring-violet-500">
                        <span>Mostrar este concerto aos meus amigos (o ficheiro do bilhete continua privado)</span>
                    </label>

                    <div class="flex items-center gap-3">
                        <button type="button"
                                id="cancel-ticket-form-btn"
                                class="rounded-xl border border-white/15 px-4 py-2 text-sm font-semibold text-gray-300 hover:bg-white/5 transition cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="rounded-xl bg-violet-600 px-5 py-2 text-sm font-bold text-white hover:bg-violet-500 transition cursor-pointer">
                            Guardar Bilhete
                        </button>
                    </div>
                </div>
            </form>
        </section>

        {{-- Secção 1: Carteira de Bilhetes (Futuros) --}}
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-white">🎟️ Carteira de Bilhetes</h2>

            @if ($upcomingTickets->isNotEmpty())
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($upcomingTickets as $ticket)
                        @php
                            $tTitle = $ticket->event->artist->name . ($ticket->event->title ? ' — ' . $ticket->event->title : '');
                            $tPlace = $ticket->event->displayLocationName()
                                . ($ticket->event->location?->city ? ' · ' . $ticket->event->location->city : '');
                        @endphp
                        <div class="rounded-2xl border border-white/10 bg-[#151024] p-6 flex flex-col justify-between gap-4 shadow-lg">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        @if ($ticket->event->artist && $ticket->event->title)
                                            <a href="{{ route('artists.show', $ticket->event->artist) }}"
                                               class="text-xs font-semibold uppercase tracking-wider text-violet-400 hover:text-violet-300">
                                                {{ $ticket->event->artist->name }}
                                            </a>
                                        @endif
                                        <h3 class="mt-1 text-lg font-bold text-white">
                                            {{ $ticket->event->title ?? $ticket->event->artist->name }}
                                        </h3>
                                    </div>

                                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $ticket->is_public ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-white/10 text-gray-300 border border-white/10' }}">
                                        {{ $ticket->is_public ? 'Público' : 'Privado' }}
                                    </span>
                                </div>

                                <p class="mt-2 text-sm text-gray-400">
                                    📍 {{ $ticket->event->displayLocationName() }}
                                    @if ($ticket->event->location?->city)
                                        · {{ $ticket->event->location->city }}
                                    @endif
                                </p>

                                <p class="mt-1 text-xs font-semibold text-fuchsia-300">
                                    📅 {{ $ticket->event->event_date->format('d/m/Y · H:i') }}
                                </p>

                                @if ($ticket->seat_info)
                                    <p class="mt-2 text-xs text-gray-300">Lugar: {{ $ticket->seat_info }}</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-white/10 pt-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($ticket->ticket_file_path || $ticket->qr_code_data)
                                        <button type="button"
                                                class="open-ticket-modal-btn rounded-lg bg-violet-600/25 border border-violet-500/40 px-3 py-1.5 text-xs font-semibold text-violet-200 hover:bg-violet-600/40 transition cursor-pointer"
                                                data-title="{{ $tTitle }}"
                                                data-date="{{ $ticket->event->event_date->format('d/m/Y · H:i') }}"
                                                data-place="{{ $tPlace }}"
                                                data-seat="{{ $ticket->seat_info ?? '' }}"
                                                data-qr="{{ $ticket->qr_code_data ?? '' }}"
                                                data-file-url="{{ $ticket->ticket_file_path ? route('tickets.file', $ticket) : '' }}"
                                                data-is-pdf="{{ $ticket->ticket_file_path && str_ends_with(strtolower($ticket->ticket_file_path), '.pdf') ? '1' : '0' }}">
                                            📄 Ver Bilhete
                                        </button>
                                    @endif

                                    @if ($ticket->event->ticket_url && ! $ticket->ticket_file_path)
                                        <a href="{{ $ticket->event->ticket_url }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="rounded-lg bg-fuchsia-600/20 border border-fuchsia-500/40 px-3 py-1.5 text-xs font-semibold text-fuchsia-200 hover:bg-fuchsia-600/35 transition">
                                            🎟️ Bilheteira Oficial ↗
                                        </a>
                                    @endif

                                    <form method="POST" action="{{ route('tickets.visibility', $ticket) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-gray-300 hover:bg-white/10 transition cursor-pointer">
                                            {{ $ticket->is_public ? 'Tornar privado' : 'Tornar público' }}
                                        </button>
                                    </form>
                                </div>

                                <form method="POST"
                                      action="{{ route('tickets.destroy', $ticket) }}"
                                      onsubmit="return confirm('Tens a certeza que queres remover este bilhete?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg border border-rose-500/30 px-2.5 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/15 transition cursor-pointer">
                                        Remover
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-white/15 bg-[#151024]/60 p-8 text-center">
                    <p class="text-sm text-gray-400">Ainda não tens concertos futuros guardados na tua Carteira.</p>
                </div>
            @endif
        </section>

        {{-- Secção 2: Passaporte de Concertos Assistidos (Passados) --}}
        <section class="space-y-4">
            <h2 class="text-xl font-bold text-white">🛂 Passaporte de Concertos Assistidos</h2>

            @if ($attendedTickets->isNotEmpty())
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($attendedTickets as $ticket)
                        <div class="rounded-2xl border border-white/10 bg-[#151024] p-6 flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        @if ($ticket->event->artist && $ticket->event->title)
                                            <a href="{{ route('artists.show', $ticket->event->artist) }}"
                                               class="text-xs font-semibold uppercase tracking-wider text-violet-400 hover:text-violet-300">
                                                {{ $ticket->event->artist->name }}
                                            </a>
                                        @endif
                                        <h3 class="mt-1 text-lg font-bold text-white">
                                            {{ $ticket->event->title ?? $ticket->event->artist->name }}
                                        </h3>
                                    </div>

                                    @if ($ticket->rating)
                                        <span class="shrink-0 rounded-full bg-amber-400/15 border border-amber-400/30 px-2.5 py-0.5 text-xs font-bold text-amber-300">
                                            ★ {{ $ticket->rating }}/5
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-2 text-sm text-gray-400">
                                    📍 {{ $ticket->event->displayLocationName() }}
                                    @if ($ticket->event->location?->city)
                                        · {{ $ticket->event->location->city }}
                                    @endif
                                </p>

                                <p class="mt-1 text-xs text-gray-400">
                                    📅 {{ $ticket->event->event_date->format('d/m/Y') }}
                                </p>

                                {{-- Classificação 1–5★ rápida no Passaporte --}}
                                <div class="mt-3 flex flex-wrap items-center gap-1.5">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <form method="POST" action="{{ route('tickets.rate', $ticket) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="rating" value="{{ $star }}">
                                            <button type="submit"
                                                    title="Classificar com {{ $star }}★"
                                                    class="rounded-lg border px-2 py-1 text-[11px] font-bold transition cursor-pointer {{ $ticket->rating && $star <= $ticket->rating ? 'border-amber-400/60 bg-amber-400/20 text-amber-300' : 'border-white/10 bg-[#0B0813]/70 text-gray-500 hover:border-amber-400/50 hover:text-amber-300' }}">
                                                {{ $star }}★
                                            </button>
                                        </form>
                                    @endfor
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 border-t border-white/10 pt-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('events.show', $ticket->event) }}"
                                       class="rounded-lg border border-violet-500/40 bg-violet-500/15 px-3 py-1.5 text-xs font-semibold text-violet-200 hover:bg-violet-500/30 transition">
                                        🎵 Ver Setlist
                                    </a>
                                    @if ($ticket->ticket_file_path)
                                        <a href="{{ route('tickets.file', $ticket) }}"
                                           target="_blank"
                                           class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-gray-200 hover:bg-white/10 transition">
                                            📄 Bilhete
                                        </a>
                                    @endif
                                </div>

                                <form method="POST"
                                      action="{{ route('tickets.destroy', $ticket) }}"
                                      onsubmit="return confirm('Tens a certeza que queres remover este registo do Passaporte?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-lg border border-rose-500/30 px-2.5 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/15 transition cursor-pointer">
                                        Remover
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-white/15 bg-[#151024]/60 p-8 text-center">
                    <p class="text-sm text-gray-400">Ainda não tens concertos passados registados no teu Passaporte.</p>
                </div>
            @endif
        </section>

        {{-- Secção 3: Músicas Mais Ouvidas ao Vivo (Live Song Plays) --}}
        @if (count($liveSongPlays) > 0)
            <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 shadow-xl space-y-4">
                <h2 class="text-xl font-bold text-white">🎶 Músicas Mais Ouvidas ao Vivo</h2>
                <div class="divide-y divide-white/5">
                    @foreach ($liveSongPlays as $idx => $song)
                        <div class="flex items-center justify-between gap-4 py-2.5 px-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-6 text-right text-xs font-mono text-gray-500">{{ $idx + 1 }}.</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-white">{{ $song['title'] }}</p>
                                    <p class="truncate text-xs text-gray-400">{{ $song['artist'] }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full border border-fuchsia-500/30 bg-fuchsia-500/15 px-3 py-0.5 text-xs font-bold text-fuchsia-300">
                                {{ $song['count'] }} {{ $song['count'] === 1 ? 'vez' : 'vezes' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Modal Privado do Bilhete & QR Code --}}
    <div id="ticket-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4">
        <div class="relative w-full max-w-lg rounded-2xl border border-white/15 bg-[#151024] p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-violet-300">Bilhete Privado</p>
                    <h3 id="modal-ticket-title" class="mt-1 text-lg font-extrabold text-white"></h3>
                    <p id="modal-ticket-meta" class="mt-0.5 text-xs text-gray-400"></p>
                    <p id="modal-ticket-seat" class="hidden mt-1 text-xs text-fuchsia-300 font-semibold"></p>
                </div>
                <button type="button"
                        id="close-ticket-modal-btn"
                        aria-label="Fechar"
                        class="rounded-lg border border-white/15 px-2.5 py-1 text-sm text-gray-300 hover:bg-white/10 transition cursor-pointer">
                    ✕
                </button>
            </div>

            <div id="modal-qr-box" class="hidden rounded-xl border border-white/10 bg-white p-5 text-center space-y-2">
                <img id="modal-qr-img" src="" alt="QR Code do Bilhete" class="mx-auto h-44 w-44">
                <p id="modal-qr-code" class="font-mono text-xs font-bold text-gray-800 break-all"></p>
            </div>

            <div id="modal-file-box" class="hidden space-y-3">
                <img id="modal-file-img" src="" alt="Ficheiro do Bilhete" class="hidden w-full rounded-xl border border-white/10 object-contain max-h-96 bg-black/40">
                <iframe id="modal-file-pdf" src="" class="hidden w-full h-96 rounded-xl border border-white/10 bg-white"></iframe>
                <a id="modal-file-link"
                   href="#"
                   target="_blank"
                   class="block w-full text-center rounded-xl bg-violet-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-violet-500 transition">
                    Abrir Ficheiro em Ecrã Inteiro ↗
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const toggleBtn = document.getElementById('toggle-ticket-form-btn');
            const cancelBtn = document.getElementById('cancel-ticket-form-btn');
            const formSection = document.getElementById('ticket-form-section');
            const locationSelect = document.getElementById('location_choice');
            const customWrapper = document.getElementById('custom-location-wrapper');
            const customInput = document.getElementById('custom_location_name');

            if (toggleBtn && formSection) {
                toggleBtn.addEventListener('click', () => formSection.classList.toggle('hidden'));
            }
            if (cancelBtn && formSection) {
                cancelBtn.addEventListener('click', () => formSection.classList.add('hidden'));
            }
            const festivalHint = document.getElementById('festival-artists-hint');
            if (locationSelect && customWrapper && customInput) {
                const syncLocationUI = () => {
                    const isOutro = locationSelect.value === 'outro_venue' || locationSelect.value === 'outro_festival';
                    customWrapper.classList.toggle('hidden', !isOutro);
                    customInput.required = isOutro;

                    const selectedOpt = locationSelect.options[locationSelect.selectedIndex];
                    const isFest = selectedOpt && selectedOpt.dataset.isFestival === '1';
                    if (festivalHint) festivalHint.classList.toggle('hidden', !isFest);
                };
                locationSelect.addEventListener('change', syncLocationUI);
                syncLocationUI();
            }

            // Modal Privado de Bilhete & QR Code
            const modal = document.getElementById('ticket-modal');
            const closeBtn = document.getElementById('close-ticket-modal-btn');
            const mTitle = document.getElementById('modal-ticket-title');
            const mMeta = document.getElementById('modal-ticket-meta');
            const mSeat = document.getElementById('modal-ticket-seat');
            const mQrBox = document.getElementById('modal-qr-box');
            const mQrImg = document.getElementById('modal-qr-img');
            const mQrCode = document.getElementById('modal-qr-code');
            const mFileBox = document.getElementById('modal-file-box');
            const mFileImg = document.getElementById('modal-file-img');
            const mFilePdf = document.getElementById('modal-file-pdf');
            const mFileLink = document.getElementById('modal-file-link');

            function closeModal() {
                modal.classList.add('hidden');
                mFilePdf.src = '';
            }

            document.querySelectorAll('.open-ticket-modal-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    mTitle.textContent = btn.dataset.title;
                    mMeta.textContent = `📅 ${btn.dataset.date} · 📍 ${btn.dataset.place}`;

                    if (btn.dataset.seat) {
                        mSeat.textContent = `Lugar: ${btn.dataset.seat}`;
                        mSeat.classList.remove('hidden');
                    } else {
                        mSeat.classList.add('hidden');
                    }

                    if (btn.dataset.qr) {
                        mQrImg.src = `https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=${encodeURIComponent(btn.dataset.qr)}`;
                        mQrCode.textContent = btn.dataset.qr;
                        mQrBox.classList.remove('hidden');
                    } else {
                        mQrBox.classList.add('hidden');
                    }

                    if (btn.dataset.fileUrl) {
                        mFileLink.href = btn.dataset.fileUrl;
                        if (btn.dataset.isPdf === '1') {
                            mFilePdf.src = btn.dataset.fileUrl;
                            mFilePdf.classList.remove('hidden');
                            mFileImg.classList.add('hidden');
                        } else {
                            mFileImg.src = btn.dataset.fileUrl;
                            mFileImg.classList.remove('hidden');
                            mFilePdf.classList.add('hidden');
                        }
                        mFileBox.classList.remove('hidden');
                    } else {
                        mFileBox.classList.add('hidden');
                    }

                    modal.classList.remove('hidden');
                });
            });

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
            }
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
            });
        })();
    </script>
@endsection
