<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. ROTAS PÚBLICAS (Visitantes e Autenticados)
Route::get('/', function () {
    return view('home');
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

    // Placeholder temporário (na T2.2 passa a ser o ProfileController!)
    Route::get('/perfil', function (Request $request) {
        $u = $request->user();
        return "Sessão ativa! Olá, {$u->name} (@{$u->username}) — Papel: {$u->role}";
    })->name('profile.show');
});

// 3. ROTAS DE ADMINISTRAÇÃO (Apenas role = 'admin')
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function (Request $request) {
        return 'Painel de Administração — Acesso autorizado a ' . $request->user()->name;
    })->name('admin.dashboard');
});