<?php

use App\Http\Controllers\AlbumRatingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TicketController;
use App\Models\AlbumRating;
use App\Models\Event;
use App\Models\User;
use App\Models\UserTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. ROTAS PÚBLICAS (Visitantes veem Landing Page; Autenticados veem Dashboard Pessoal)
Route::get('/', function (Request $request) {
    /** @var \App\Models\User|null $user */
    $user = $request->user();

    if (! $user) {
        return view('home');
    }

    $upcomingTickets = $user->tickets()
        ->with(['event.artist', 'event.location'])
        ->whereHas('event', fn ($q) => $q->where('event_date', '>', now()))
        ->get()
        ->sortBy('event.event_date')
        ->values();

    return view('home', compact('upcomingTickets'));
})->name('home');

// Pesquisa Global Unificada (acessível a Visitantes e Utilizadores Registados — UC03)
Route::get('/pesquisa', [SearchController::class, 'index'])->name('search.index');
Route::get('/api/pesquisa', [SearchController::class, 'suggest'])->name('search.suggest');

// Páginas públicas de Artistas e Álbuns (UC03 / UC04)
Route::get('/artistas/deezer/{deezerId}', [CatalogController::class, 'openDeezerArtist'])->name('artists.deezer');
Route::get('/artistas/{artist}', [CatalogController::class, 'showArtist'])->name('artists.show');
Route::get('/albuns/deezer/{deezerId}', [CatalogController::class, 'openDeezerAlbum'])->name('albums.deezer');
Route::get('/albuns/{album}', [CatalogController::class, 'showAlbum'])->name('albums.show');

// Página pública de Concerto & Setlist (UC06)
Route::get('/concertos/{event}', [TicketController::class, 'showEvent'])->name('events.show');

// Página pública de Sala ou Festival (RF06)
Route::get('/locais/{location}', [MapController::class, 'showLocation'])->name('locations.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/auth/{provider}/redirect', [AuthController::class, 'redirect'])->name('auth.redirect');
    Route::get('/auth/{provider}/callback', [AuthController::class, 'callback'])->name('auth.callback');

    if (app()->environment('local')) {
        Route::post('/dev-login/{user}', [AuthController::class, 'devLogin'])->name('auth.dev-login');
    }
});

// 2. ROTAS PROTEGIDAS (Apenas Utilizadores Autenticados: user ou admin)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/perfil', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/perfil/musica', [ProfileController::class, 'updateFeaturedTrack'])->name('profile.track.update');
    Route::get('/api/deezer/search', [ProfileController::class, 'searchTracks'])->name('profile.track.search');

    // Classificação de Álbuns 1–5★ sem texto (UC04)
    Route::post('/albuns/{album}/avaliar', [AlbumRatingController::class, 'store'])->name('albums.rate');
    Route::delete('/albuns/{album}/avaliar', [AlbumRatingController::class, 'destroy'])->name('albums.rate.destroy');

    // Carteira de Bilhetes & Passaporte (UC05)
    Route::get('/passaporte', [TicketController::class, 'index'])->name('tickets.index');
    Route::post('/bilhetes', [TicketController::class, 'store'])->name('tickets.store');
    Route::patch('/bilhetes/{ticket}/visibilidade', [TicketController::class, 'toggleVisibility'])->name('tickets.visibility');
    Route::patch('/bilhetes/{ticket}/avaliar', [TicketController::class, 'rate'])->name('tickets.rate');
    Route::get('/bilhetes/{ticket}/ficheiro', [TicketController::class, 'showFile'])->name('tickets.file');
    Route::delete('/bilhetes/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
    Route::post('/concertos/{event}/adicionar', [TicketController::class, 'attachEvent'])->name('events.attach');
    Route::post('/concertos/{event}/setlist', [TicketController::class, 'saveSetlist'])->name('events.setlist.store');

    // Mapa Interativo & Estatísticas Ao Vivo (RF06)
    Route::get('/mapa', [MapController::class, 'index'])->name('map.index');
});

// 3. ROTAS DE ADMINISTRAÇÃO (Apenas role = 'admin')
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function () {
        $totals = [
            'users' => User::count(),
            'events' => Event::count(),
            'tickets' => UserTicket::count(),
            'ratings' => AlbumRating::count(),
        ];

        $users = User::withCount('tickets')->orderBy('id')->get();

        return view('admin.dashboard', compact('totals', 'users'));
    })->name('admin.dashboard');
});