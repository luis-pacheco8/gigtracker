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