<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Services\DeezerService;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Página dedicada de um Artista (BD local + discografia Deezer + concertos).
     */
    public function showArtist(Artist $artist, DeezerService $deezer)
    {
        $artist->load([
            'albums' => fn ($q) => $q->withAvg('ratings', 'rating')->withCount('ratings')->orderByDesc('release_date'),
            'events' => fn ($q) => $q->with('location')->orderByDesc('event_date'),
        ]);

        $deezerAlbums = [];
        if ($artist->deezer_id) {
            $details = $deezer->getArtistDetails($artist->deezer_id);
            $localDeezerIds = $artist->albums->pluck('deezer_id')->filter()->all();
            $localTitles = $artist->albums->pluck('title')->map(fn ($t) => mb_strtolower($t))->all();

            $deezerAlbums = collect($details['albums'] ?? [])
                ->reject(fn (array $al) =>
                    in_array($al['deezer_id'], $localDeezerIds, true)
                    || in_array(mb_strtolower($al['title']), $localTitles, true)
                )
                ->values()
                ->all();
        }

        return view('catalog.artist', compact('artist', 'deezerAlbums'));
    }

    /**
     * Importa (ou reutiliza) um Artista da Deezer API e abre a sua página dedicada.
     */
    public function openDeezerArtist(string $deezerId, DeezerService $deezer)
    {
        $artist = Artist::where('deezer_id', $deezerId)->first();

        if (! $artist) {
            $details = $deezer->getArtistDetails($deezerId);
            abort_unless($details, 404, 'Artista não encontrado na Deezer.');

            $artist = Artist::firstOrCreate(
                ['deezer_id' => $details['deezer_id']],
                [
                    'name' => $details['name'],
                    'image_url' => $details['image_url'],
                ]
            );
        }

        return redirect()->route('artists.show', $artist);
    }

    /**
     * Página dedicada de um Álbum (Capa, Média Global, Votação 1–5★ e Tracklist com Previews 30s).
     */
    public function showAlbum(Request $request, Album $album, DeezerService $deezer)
    {
        $album->load('artist')
            ->loadAvg('ratings', 'rating')
            ->loadCount('ratings');

        $userRating = null;
        if ($request->user()) {
            $userRating = $album->ratings()
                ->where('user_id', $request->user()->id)
                ->value('rating');
        }

        $tracks = [];
        if ($album->deezer_id) {
            $details = $deezer->getAlbumDetails($album->deezer_id);
            $tracks = $details['tracks'] ?? [];
        }

        $platform = $request->user()?->preferred_platform ?? 'spotify';
        $platformLink = $deezer->buildPlatformLink($platform, $album->title, $album->artist->name ?? '');

        return view('catalog.album', [
            'album' => $album,
            'avgRating' => $album->ratings_avg_rating ? round((float) $album->ratings_avg_rating, 1) : null,
            'ratingsCount' => (int) $album->ratings_count,
            'userRating' => $userRating,
            'tracks' => $tracks,
            'platformLink' => $platformLink,
        ]);
    }

    /**
     * Importa (ou reutiliza) um Álbum da Deezer API e abre a sua página dedicada.
     */
    public function openDeezerAlbum(string $deezerId, DeezerService $deezer)
    {
        $album = Album::where('deezer_id', $deezerId)->first();

        if (! $album) {
            $details = $deezer->getAlbumDetails($deezerId);
            abort_unless($details, 404, 'Álbum não encontrado na Deezer.');

            $artist = Artist::where('deezer_id', $details['artist_deezer_id'])
                ->orWhere('name', $details['artist_name'])
                ->first();

            if (! $artist) {
                $artist = Artist::create([
                    'name' => $details['artist_name'],
                    'genre' => $details['genre'],
                    'image_url' => $details['artist_image_url'],
                    'deezer_id' => $details['artist_deezer_id'],
                ]);
            }

            $releaseDate = $details['release_date'];
            if (! $releaseDate || str_starts_with($releaseDate, '0000')) {
                $releaseDate = null;
            }

            $album = Album::firstOrCreate(
                ['deezer_id' => $details['deezer_id']],
                [
                    'artist_id' => $artist->id,
                    'title' => $details['title'],
                    'release_date' => $releaseDate,
                    'cover_url' => $details['cover_url'],
                ]
            );
        }

        return redirect()->route('albums.show', $album);
    }
}
