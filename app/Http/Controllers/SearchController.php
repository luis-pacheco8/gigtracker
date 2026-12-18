<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Event;
use App\Models\Location;
use App\Services\DeezerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Página de resultados da Pesquisa Global Unificada (UC03).
     * Acessível a Visitantes e Utilizadores Registados.
     */
    public function index(Request $request, DeezerService $deezer)
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 2) {
            $featuredAlbums = Album::with('artist')
                ->withAvg('ratings', 'rating')
                ->withCount('ratings')
                ->orderByDesc('ratings_count')
                ->limit(6)
                ->get();

            return view('search.index', [
                'query' => $query,
                'results' => null,
                'featuredAlbums' => $featuredAlbums,
            ]);
        }

        $results = $this->runUnifiedSearch($request, $deezer, $query, 6);

        return view('search.index', [
            'query' => $query,
            'results' => $results,
            'featuredAlbums' => collect(),
        ]);
    }

    /**
     * Endpoint JSON para o dropdown em tempo real no cabeçalho (debounce 350ms).
     */
    public function suggest(Request $request, DeezerService $deezer): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([
                'artists' => [],
                'albums' => [],
                'events' => [],
                'locations' => [],
                'friends' => [],
            ]);
        }

        return response()->json($this->runUnifiedSearch($request, $deezer, $query, 4));
    }

    /**
     * Executa a pesquisa unificada (BD Local + Deezer API + Amigos mútuos).
     */
    private function runUnifiedSearch(Request $request, DeezerService $deezer, string $query, int $limit): array
    {
        $like = "%{$query}%";

        // 1. Artistas (BD Local + Deezer sem duplicados)
        $localArtists = Artist::where('name', 'like', $like)
            ->limit($limit)
            ->get()
            ->map(fn (Artist $a) => [
                'source' => 'local',
                'id' => $a->id,
                'deezer_id' => $a->deezer_id,
                'name' => $a->name,
                'genre' => $a->genre,
                'image_url' => $a->image_url,
            ]);

        $seenArtistIds = $localArtists->pluck('deezer_id')->filter()->all();
        $seenArtistNames = $localArtists->pluck('name')->map(fn ($n) => mb_strtolower($n))->all();

        $deezerArtists = collect($deezer->searchArtists($query, $limit))
            ->reject(fn (array $a) =>
                in_array($a['deezer_id'], $seenArtistIds, true)
                || in_array(mb_strtolower($a['name']), $seenArtistNames, true)
            )
            ->map(fn (array $a) => [
                'source' => 'deezer',
                'id' => null,
                'deezer_id' => $a['deezer_id'],
                'name' => $a['name'],
                'genre' => null,
                'image_url' => $a['image_url'],
            ]);

        $artists = $localArtists->concat($deezerArtists)->take($limit)->values()->all();

        // 2. Álbuns (BD Local com média global + Deezer sem duplicados)
        $localAlbums = Album::with('artist')
            ->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhereHas('artist', fn ($aq) => $aq->where('name', 'like', $like));
            })
            ->limit($limit)
            ->get()
            ->map(fn (Album $al) => [
                'source' => 'local',
                'id' => $al->id,
                'deezer_id' => $al->deezer_id,
                'title' => $al->title,
                'artist_name' => $al->artist->name ?? 'Artista desconhecido',
                'cover_url' => $al->cover_url,
                'avg_rating' => $al->ratings_avg_rating ? round((float) $al->ratings_avg_rating, 1) : null,
                'ratings_count' => (int) $al->ratings_count,
            ]);

        $seenAlbumIds = $localAlbums->pluck('deezer_id')->filter()->all();
        $seenAlbumKeys = $localAlbums
            ->map(fn ($al) => mb_strtolower($al['title'].'|'.$al['artist_name']))
            ->all();

        $deezerAlbums = collect($deezer->searchAlbums($query, $limit))
            ->reject(fn (array $al) =>
                in_array($al['deezer_id'], $seenAlbumIds, true)
                || in_array(mb_strtolower($al['title'].'|'.$al['artist_name']), $seenAlbumKeys, true)
            )
            ->map(fn (array $al) => [
                'source' => 'deezer',
                'id' => null,
                'deezer_id' => $al['deezer_id'],
                'title' => $al['title'],
                'artist_name' => $al['artist_name'],
                'cover_url' => $al['cover_url'],
                'avg_rating' => null,
                'ratings_count' => 0,
            ]);

        $albums = $localAlbums->concat($deezerAlbums)->take($limit)->values()->all();

        // 3. Concertos (BD Local)
        $events = Event::with(['artist', 'location'])
            ->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('custom_location_name', 'like', $like)
                    ->orWhereHas('artist', fn ($aq) => $aq->where('name', 'like', $like))
                    ->orWhereHas('location', fn ($lq) => $lq->where('name', 'like', $like)->orWhere('city', 'like', $like));
            })
            ->orderByDesc('event_date')
            ->limit($limit)
            ->get()
            ->map(fn (Event $ev) => [
                'id' => $ev->id,
                'title' => $ev->title ?? $ev->artist->name,
                'artist_name' => $ev->artist->name ?? '',
                'location_name' => $ev->location?->name ?? $ev->custom_location_name ?? 'Local a anunciar',
                'city' => $ev->location?->city,
                'event_date' => $ev->event_date->format('d/m/Y'),
                'is_upcoming' => $ev->event_date->isFuture(),
            ])
            ->all();

        // 4. Salas e Festivais (BD Local)
        $locations = Location::where('name', 'like', $like)
            ->orWhere('city', 'like', $like)
            ->withCount('events')
            ->limit($limit)
            ->get()
            ->map(fn (Location $loc) => [
                'id' => $loc->id,
                'name' => $loc->name,
                'type' => $loc->type,
                'city' => $loc->city,
                'events_count' => (int) $loc->events_count,
            ])
            ->all();

        // 5. Amigos (REGRA UC03: APENAS se autenticado e APENAS amigos mútuos!)
        $friends = [];
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        if ($user) {
            $friends = $user->friends()
                ->where(function ($q) use ($like) {
                    $q->where('users.name', 'like', $like)
                        ->orWhere('users.username', 'like', $like);
                })
                ->limit($limit)
                ->get()
                ->map(fn ($friend) => [
                    'id' => $friend->id,
                    'name' => $friend->name,
                    'username' => $friend->username,
                    'avatar_url' => $friend->avatar_url,
                ])
                ->all();
        }

        return [
            'artists' => $artists,
            'albums' => $albums,
            'events' => $events,
            'locations' => $locations,
            'friends' => $friends,
        ];
    }
}
