<?php

namespace App\Http\Controllers;

use App\Services\DeezerService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request, DeezerService $deezer)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $stats = [
            'tickets' => $user->tickets()->count(),
            'ratings' => $user->albumRatings()->count(),
            'friends' => $user->friends()->count(),
        ];

        $platformLink = $user->featured_track_title
            ? $deezer->buildPlatformLink(
                $user->preferred_platform,
                $user->featured_track_title,
                (string) $user->featured_track_artist
            )
            : null;

        return view('profile.show', compact('user', 'stats', 'platformLink'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'alpha_dash',
                'min:3',
                'max:30',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'bio' => ['nullable', 'string', 'max:280'],
            'preferred_platform' => [
                'required',
                Rule::in(['spotify', 'apple_music', 'deezer', 'youtube_music']),
            ],
        ]);

        $user->update($validated);

        return redirect()
            ->route('profile.show')
            ->with('status', 'Perfil atualizado com sucesso!');
    }

    // Guarda a música escolhida diretamente dos resultados da API da Deezer
    public function updateFeaturedTrack(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $validated = $request->validate([
            'featured_track_title' => ['required', 'string', 'max:255'],
            'featured_track_artist' => ['required', 'string', 'max:255'],
            'featured_track_cover_url' => ['nullable', 'url', 'max:1000'],
            'featured_track_preview_url' => ['nullable', 'url', 'max:1000'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('profile.show')
            ->with('status', 'Música em Destaque atualizada via Deezer!');
    }

    // Endpoint JSON para pesquisa em tempo real enquanto o utilizador escreve
    public function searchTracks(Request $request, DeezerService $deezer)
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        return response()->json($deezer->searchTracks($query, 5));
    }
}
