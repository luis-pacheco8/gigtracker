<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Models\AlbumRating;
use App\Models\Artist;
use App\Models\Event;
use App\Models\Location;
use App\Models\User;
use App\Models\UserTicket;
use Illuminate\Support\Facades\Route;

// 1. ROTAS PÚBLICAS (Visitantes e Autenticados)
Route::get('/', function () {
    $stats = [
        'events' => Event::count(),
        'artists' => Artist::count(),
        'cities' => Location::distinct('city')->count('city'),
    ];

    $upcomingEvents = Event::with(['artist', 'location'])
        ->where('event_date', '>', now())
        ->orderBy('event_date')
        ->get();

    return view('home', compact('stats', 'upcomingEvents'));
})->name('home');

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

        // withCount('tickets') conta os bilhetes de todos os utilizadores numa única query otimizada!
        $users = User::withCount('tickets')->orderBy('id')->get();

        return view('admin.dashboard', compact('totals', 'users'));
    })->name('admin.dashboard');
});