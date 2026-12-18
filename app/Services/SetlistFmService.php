<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Http;

class SetlistFmService
{
    /**
     * Pesquisa a setlist oficial na Setlist.fm API por artista e data do concerto.
     * Devolve null caso a chave não esteja configurada ou não existam resultados.
     */
    public function fetchSetlist(string $artistName, CarbonInterface $eventDate, ?string $city = null): ?array
    {
        $apiKey = (string) config('services.setlistfm.key');
        if ($apiKey === '') {
            return null;
        }

        $params = [
            'artistName' => $artistName,
            'date' => $eventDate->format('d-m-Y'),
        ];

        if ($city) {
            $params['cityName'] = $city;
        }

        $response = Http::timeout(6)
            ->withHeaders([
                'x-api-key' => $apiKey,
                'Accept' => 'application/json',
            ])
            ->get('https://api.setlist.fm/rest/1.0/search/setlists', $params);

        if (! $response->successful()) {
            return null;
        }

        $first = $response->json('setlist.0');
        if (! is_array($first)) {
            return null;
        }

        $tracks = [];
        foreach ($first['sets']['set'] ?? [] as $set) {
            foreach ($set['song'] ?? [] as $song) {
                $name = trim((string) ($song['name'] ?? ''));
                if ($name !== '') {
                    $tracks[] = $name;
                }
            }
        }

        if ($tracks === []) {
            return null;
        }

        return [
            'setlistfm_id' => isset($first['id']) ? (string) $first['id'] : null,
            'tracks' => array_values($tracks),
        ];
    }
}
