<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DeezerService
{
    /**
     * Pesquisa faixas na API pública da Deezer e devolve dados prontos para a vista.
     */
    public function searchTracks(string $query, int $limit = 5): array
    {
        $response = Http::timeout(6)->get('https://api.deezer.com/search', [
            'q' => $query,
            'limit' => $limit,
        ]);

        if (! $response->successful()) {
            return [];
        }

        return collect($response->json('data', []))
            ->map(fn (array $track) => [
                'title' => $track['title'] ?? '',
                'artist' => $track['artist']['name'] ?? '',
                'cover_url' => $track['album']['cover_medium'] ?? null,
                'preview_url' => $track['preview'] ?? null,
            ])
            ->filter(fn (array $track) => $track['title'] !== '')
            ->values()
            ->all();
    }

    /**
     * Pesquisa artistas na API pública da Deezer (UC03).
     */
    public function searchArtists(string $query, int $limit = 5): array
    {
        $response = Http::timeout(6)->get('https://api.deezer.com/search/artist', [
            'q' => $query,
            'limit' => $limit,
        ]);

        if (! $response->successful()) {
            return [];
        }

        return collect($response->json('data', []))
            ->map(fn (array $artist) => [
                'deezer_id' => isset($artist['id']) ? (string) $artist['id'] : null,
                'name' => $artist['name'] ?? '',
                'image_url' => $artist['picture_medium'] ?? $artist['picture'] ?? null,
                'nb_album' => $artist['nb_album'] ?? 0,
            ])
            ->filter(fn (array $artist) => $artist['name'] !== '' && $artist['deezer_id'] !== null)
            ->values()
            ->all();
    }

    /**
     * Pesquisa álbuns na API pública da Deezer (UC03 / UC04).
     */
    public function searchAlbums(string $query, int $limit = 6): array
    {
        $response = Http::timeout(6)->get('https://api.deezer.com/search/album', [
            'q' => $query,
            'limit' => $limit,
        ]);

        if (! $response->successful()) {
            return [];
        }

        return collect($response->json('data', []))
            ->map(fn (array $album) => [
                'deezer_id' => isset($album['id']) ? (string) $album['id'] : null,
                'title' => $album['title'] ?? '',
                'artist_name' => $album['artist']['name'] ?? 'Artista desconhecido',
                'artist_deezer_id' => isset($album['artist']['id']) ? (string) $album['artist']['id'] : null,
                'cover_url' => $album['cover_medium'] ?? $album['cover'] ?? null,
            ])
            ->filter(fn (array $album) => $album['title'] !== '' && $album['deezer_id'] !== null)
            ->values()
            ->all();
    }

    /**
     * Obtém detalhes de um artista e os seus álbuns na Deezer API.
     */
    public function getArtistDetails(string $deezerId): ?array
    {
        $response = Http::timeout(6)->get("https://api.deezer.com/artist/{$deezerId}");

        if (! $response->successful() || $response->json('error')) {
            return null;
        }

        $artist = $response->json();

        $albumsResponse = Http::timeout(6)->get("https://api.deezer.com/artist/{$deezerId}/albums", [
            'limit' => 12,
        ]);

        $albums = $albumsResponse->successful()
            ? collect($albumsResponse->json('data', []))
                ->map(fn (array $album) => [
                    'deezer_id' => isset($album['id']) ? (string) $album['id'] : null,
                    'title' => $album['title'] ?? '',
                    'release_date' => $album['release_date'] ?? null,
                    'cover_url' => $album['cover_medium'] ?? $album['cover'] ?? null,
                ])
                ->filter(fn (array $album) => $album['title'] !== '' && $album['deezer_id'] !== null)
                ->values()
                ->all()
            : [];

        return [
            'deezer_id' => (string) $artist['id'],
            'name' => $artist['name'] ?? '',
            'image_url' => $artist['picture_big'] ?? $artist['picture_medium'] ?? null,
            'albums' => $albums,
        ];
    }

    /**
     * Obtém detalhes completos de um álbum (incluindo tracklist com previews de 30s).
     */
    public function getAlbumDetails(string $deezerId): ?array
    {
        $response = Http::timeout(6)->get("https://api.deezer.com/album/{$deezerId}");

        if (! $response->successful() || $response->json('error')) {
            return null;
        }

        $album = $response->json();

        $tracks = collect($album['tracks']['data'] ?? [])
            ->map(fn (array $track, int $index) => [
                'number' => $index + 1,
                'title' => $track['title'] ?? '',
                'duration' => $track['duration'] ?? 0,
                'preview_url' => $track['preview'] ?? null,
            ])
            ->filter(fn (array $track) => $track['title'] !== '')
            ->values()
            ->all();

        return [
            'deezer_id' => (string) $album['id'],
            'title' => $album['title'] ?? '',
            'release_date' => $album['release_date'] ?? null,
            'cover_url' => $album['cover_big'] ?? $album['cover_medium'] ?? null,
            'genre' => $album['genres']['data'][0]['name'] ?? null,
            'artist_deezer_id' => isset($album['artist']['id']) ? (string) $album['artist']['id'] : null,
            'artist_name' => $album['artist']['name'] ?? 'Artista desconhecido',
            'artist_image_url' => $album['artist']['picture_medium'] ?? null,
            'tracks' => $tracks,
        ];
    }

    /**
     * Gera dinamicamente o botão e o URL para a plataforma preferida do utilizador.
     */
    public function buildPlatformLink(string $platform, string $title, string $artist): array
    {
        $term = urlencode(trim("{$title} {$artist}"));

        return match ($platform) {
            'apple_music' => [
                'label' => 'Abrir no Apple Music',
                'url' => "https://music.apple.com/search?term={$term}",
            ],
            'deezer' => [
                'label' => 'Abrir na Deezer',
                'url' => "https://www.deezer.com/search/{$term}",
            ],
            'youtube_music' => [
                'label' => 'Abrir no YouTube Music',
                'url' => "https://music.youtube.com/search?q={$term}",
            ],
            default => [
                'label' => 'Abrir no Spotify',
                'url' => "https://open.spotify.com/search/{$term}",
            ],
        };
    }
}
