<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Event;
use App\Models\Location;
use App\Models\UserTicket;
use App\Services\DeezerService;
use App\Services\SetlistFmService;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    /**
     * Lista a Carteira de Bilhetes (Futuros), o Passaporte (Assistidos) e as Músicas Mais Ouvidas ao Vivo.
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $tickets = $user->tickets()
            ->with(['event.artist', 'event.location'])
            ->get();

        $upcomingTickets = $tickets
            ->filter(fn (UserTicket $t) => $t->event && $t->event->event_date->isFuture())
            ->sortBy('event.event_date')
            ->values();

        $attendedTickets = $tickets
            ->filter(fn (UserTicket $t) => $t->event && ! $t->event->event_date->isFuture())
            ->sortByDesc('event.event_date')
            ->values();

        // Ranking automático das Músicas Mais Ouvidas ao Vivo (Live Song Plays — RF06)
        $songCounts = [];
        foreach ($attendedTickets as $ticket) {
            $tracks = $ticket->event->setlist_tracks ?? [];
            $artistName = $ticket->event->artist->name ?? '';

            if (! is_array($tracks)) {
                continue;
            }

            foreach ($tracks as $song) {
                $songName = is_array($song) ? trim((string) ($song['title'] ?? $song['name'] ?? '')) : trim((string) $song);
                if ($songName === '') {
                    continue;
                }

                $key = mb_strtolower($songName.'|'.$artistName);
                if (! isset($songCounts[$key])) {
                    $songCounts[$key] = [
                        'title' => $songName,
                        'artist' => $artistName,
                        'count' => 0,
                    ];
                }
                $songCounts[$key]['count']++;
            }
        }

        usort($songCounts, fn (array $a, array $b) => $b['count'] <=> $a['count'] ?: strcmp($a['title'], $b['title']));
        $liveSongPlays = array_slice($songCounts, 0, 10);

        $passportStats = [
            'upcoming' => $upcomingTickets->count(),
            'attended' => $attendedTickets->count(),
            'artists' => $attendedTickets->pluck('event.artist_id')->filter()->unique()->count(),
        ];

        $locations = Location::orderBy('type')->orderBy('name')->get();
        $artists = Artist::orderBy('name')->get();

        return view('tickets.index', compact(
            'upcomingTickets',
            'attendedTickets',
            'passportStats',
            'liveSongPlays',
            'locations',
            'artists'
        ));
    }

    /**
     * Guarda um novo bilhete/concerto na Carteira ou no Passaporte (com upload privado PDF/Imagem).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'artist_name' => ['required', 'string', 'max:500'],
            'event_title' => ['nullable', 'string', 'max:150'],
            'event_date' => ['required', 'date'],
            'location_choice' => ['required', 'string'],
            'custom_location_name' => ['nullable', 'required_if:location_choice,outro_venue,outro_festival', 'string', 'max:150'],
            'seat_info' => ['nullable', 'string', 'max:150'],
            'is_public' => ['nullable', 'boolean'],
            'ticket_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'custom_location_name.required_if' => 'Indica o nome do recinto ou festa local quando escolhes "Outro".',
            'ticket_file.mimes' => 'O bilhete tem de ser um ficheiro PDF ou imagem (JPG, PNG, WEBP).',
            'ticket_file.max' => 'O ficheiro do bilhete não pode ultrapassar 10 MB.',
        ]);

        // 1. Define Recinto/Festival oficial OU opção "Outro" (sem poluir locations)
        $locationId = null;
        $customLocationName = null;
        $isFestival = false;

        if (in_array($validated['location_choice'], ['outro_venue', 'outro_festival'], true)) {
            $cleanName = trim((string) $validated['custom_location_name']);
            $isFestival = $validated['location_choice'] === 'outro_festival';
            $customLocationName = $isFestival ? '[Festival] '.$cleanName : $cleanName;
        } else {
            $location = Location::findOrFail((int) $validated['location_choice']);
            $locationId = $location->id;
            $isFestival = $location->type === 'festival';
        }

        // 2. Em festivais, permite vários artistas separados por vírgula (ex.: "Arctic Monkeys, Radiohead")
        $artistNames = $isFestival
            ? collect(explode(',', $validated['artist_name']))
                ->map(fn ($name) => trim($name))
                ->filter(fn ($name) => $name !== '')
                ->unique(fn ($name) => mb_strtolower($name))
                ->values()
                ->all()
            : [trim($validated['artist_name'])];

        // 3. Upload privado do ficheiro (storage/app/private/tickets)
        $filePath = null;
        if ($request->hasFile('ticket_file')) {
            $filePath = $request->file('ticket_file')->store('tickets', 'local');
        }

        // 4. Cria/reutiliza Artista, Evento e UserTicket para cada artista indicado
        foreach ($artistNames as $artistName) {
            $artist = Artist::whereRaw('LOWER(name) = ?', [mb_strtolower($artistName)])->first()
                ?? Artist::create(['name' => $artistName]);

            $event = Event::firstOrCreate(
                [
                    'artist_id' => $artist->id,
                    'location_id' => $locationId,
                    'custom_location_name' => $customLocationName,
                    'event_date' => $validated['event_date'],
                ],
                [
                    'title' => filled($validated['event_title'] ?? null) ? trim($validated['event_title']) : null,
                ]
            );

            UserTicket::create([
                'user_id' => $request->user()->id,
                'event_id' => $event->id,
                'ticket_file_path' => $filePath,
                'seat_info' => filled($validated['seat_info'] ?? null) ? trim($validated['seat_info']) : null,
                'is_public' => $request->boolean('is_public'),
            ]);
        }

        $count = count($artistNames);

        return redirect()
            ->route('tickets.index')
            ->with('status', $count > 1 ? "{$count} concertos do festival guardados com sucesso!" : 'Bilhete guardado com sucesso!');
    }

    /**
     * Adiciona rapidamente um concerto existente do catálogo à Carteira ou Passaporte do utilizador.
     */
    public function attachEvent(Request $request, Event $event): RedirectResponse
    {
        UserTicket::firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'event_id' => $event->id,
            ],
            [
                'is_public' => true,
            ]
        );

        return redirect()
            ->back()
            ->with('status', $event->event_date->isFuture() ? 'Bilhete adicionado à tua Carteira!' : 'Concerto adicionado ao teu Passaporte!');
    }

    /**
     * Classifica um concerto assistido no Passaporte (1 a 5 estrelas, sem texto — RF04 / RF05).
     */
    public function rate(Request $request, UserTicket $ticket): RedirectResponse
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        $ticket->update(['rating' => $validated['rating'] ?? null]);

        return redirect()
            ->back()
            ->with('status', $ticket->rating ? "Concerto classificado com {$ticket->rating}★!" : 'Classificação removida.');
    }

    /**
     * Página pública de detalhe de um Concerto com Média Global e Setlist (UC06).
     */
    public function showEvent(Request $request, Event $event, SetlistFmService $setlistFm, DeezerService $deezer)
    {
        $event->load(['artist', 'location']);

        // Se for concerto passado sem setlist em cache, tenta importar da Setlist.fm API
        if (empty($event->setlist_tracks) && ! $event->event_date->isFuture() && $event->artist) {
            $fetched = $setlistFm->fetchSetlist(
                $event->artist->name,
                $event->event_date,
                $event->location?->city
            );

            if ($fetched) {
                $event->update([
                    'setlist_tracks' => $fetched['tracks'],
                    'setlistfm_id' => $event->setlistfm_id ?? $fetched['setlistfm_id'],
                ]);
                $event->refresh();
            }
        }

        $ratingStats = UserTicket::where('event_id', $event->id)
            ->whereNotNull('rating')
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as votes_count')
            ->first();

        $userTicket = null;
        if ($request->user()) {
            $userTicket = UserTicket::where('event_id', $event->id)
                ->where('user_id', $request->user()->id)
                ->first();
        }

        $platform = $request->user()?->preferred_platform ?? 'spotify';
        $tracks = collect($event->setlist_tracks ?? [])
            ->map(function ($track) use ($deezer, $platform, $event) {
                $title = is_array($track) ? trim((string) ($track['title'] ?? $track['name'] ?? '')) : trim((string) $track);
                if ($title === '') {
                    return null;
                }

                return [
                    'title' => $title,
                    'link' => $deezer->buildPlatformLink($platform, $title, $event->artist->name ?? ''),
                ];
            })
            ->filter()
            ->values()
            ->all();

        return view('events.show', [
            'event' => $event,
            'tracks' => $tracks,
            'avgRating' => $ratingStats && $ratingStats->avg_rating ? round((float) $ratingStats->avg_rating, 1) : null,
            'votesCount' => (int) ($ratingStats->votes_count ?? 0),
            'userTicket' => $userTicket,
        ]);
    }

    /**
     * Permite registar as faixas da setlist manualmente quando o concerto ainda não tem setlist.
     */
    public function saveSetlist(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'tracks_text' => ['required', 'string', 'max:5000'],
        ]);

        $tracks = collect(preg_split('/\r\n|\r|\n/', $validated['tracks_text']))
            ->map(fn ($line) => trim((string) $line))
            ->filter(fn ($line) => $line !== '')
            ->values()
            ->all();

        if ($tracks === []) {
            return redirect()->back()->withErrors(['tracks_text' => 'Escreve pelo menos uma música (uma por linha).']);
        }

        $event->update(['setlist_tracks' => $tracks]);

        return redirect()
            ->route('events.show', $event)
            ->with('status', 'Setlist guardada com sucesso!');
    }

    /**
     * Alterna a visibilidade do bilhete (Público para Amigos <-> Privado).
     */
    public function toggleVisibility(Request $request, UserTicket $ticket): RedirectResponse
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        $ticket->update(['is_public' => ! $ticket->is_public]);

        return redirect()
            ->route('tickets.index')
            ->with('status', $ticket->is_public ? 'Concerto visível para amigos.' : 'Concerto marcado como privado.');
    }

    /**
     * Serve o ficheiro PDF/Imagem do bilhete estritamente ao próprio dono (HTTP 403 para terceiros).
     */
    public function showFile(Request $request, UserTicket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403, 'Acesso negado a este bilhete.');

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        abort_unless($ticket->ticket_file_path && $disk->exists($ticket->ticket_file_path), 404);

        return $disk->response($ticket->ticket_file_path);
    }

    /**
     * Elimina o bilhete (e apaga o ficheiro privado do disco).
     */
    public function destroy(Request $request, UserTicket $ticket): RedirectResponse
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);

        if ($ticket->ticket_file_path) {
            $sharedElsewhere = UserTicket::where('ticket_file_path', $ticket->ticket_file_path)
                ->where('id', '!=', $ticket->id)
                ->exists();

            if (! $sharedElsewhere && Storage::disk('local')->exists($ticket->ticket_file_path)) {
                Storage::disk('local')->delete($ticket->ticket_file_path);
            }
        }

        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('status', 'Bilhete removido.');
    }
}
