<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\AlbumRating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AlbumRatingController extends Controller
{
    /**
     * Cria ou atualiza a classificação (1 a 5 estrelas, sem texto) do utilizador no álbum (UC04).
     */
    public function store(Request $request, Album $album): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        AlbumRating::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'album_id' => $album->id,
            ],
            [
                'rating' => $validated['rating'],
            ]
        );

        return redirect()
            ->route('albums.show', $album)
            ->with('status', "Classificação de {$validated['rating']}★ guardada!");
    }

    /**
     * Remove a classificação do utilizador no álbum (UC04 A1).
     */
    public function destroy(Request $request, Album $album): RedirectResponse
    {
        AlbumRating::where('user_id', $request->user()->id)
            ->where('album_id', $album->id)
            ->delete();

        return redirect()
            ->route('albums.show', $album)
            ->with('status', 'A tua classificação foi removida.');
    }
}
