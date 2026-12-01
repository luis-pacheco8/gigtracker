<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    private const ALLOWED_PROVIDERS = ['google', 'spotify'];

    // Mostra a página de Login
    public function showLogin()
    {
        $demoUsers = app()->environment('local')
            ? User::orderBy('id')->get()
            : collect();

        return view('auth.login', compact('demoUsers'));
    }

    // Passo 1 do OAuth: redireciona o utilizador para o Google ou Spotify
    public function redirect(string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        return Socialite::driver($provider)->redirect();
    }

    // Passo 3 do OAuth: recebe os dados do Google/Spotify e inicia sessão
    public function callback(Request $request, string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        $socialUser = Socialite::driver($provider)->user();

        // Procura pelo par único (oauth_provider + oauth_id); se não existir, cria!
        $user = User::updateOrCreate(
            [
                'oauth_provider' => $provider,
                'oauth_id' => $socialUser->getId(),
            ],
            [
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Utilizador',
                'email' => $socialUser->getEmail(),
                'avatar_url' => $socialUser->getAvatar(),
            ]
        );

        // Se ainda não tiver @username, gera um único automaticamente
        if (! $user->username) {
            $base = Str::slug($user->name, '') ?: 'user';
            $user->update(['username' => $base . $user->id]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate(); // Proteção contra Session Fixation

        return redirect()->intended('/perfil');
    }

    // Login rápido APENAS em ambiente local (bloqueado em produção no Azure!)
    public function devLogin(Request $request, User $user)
    {
        abort_unless(app()->environment('local'), 403);

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended('/perfil');
    }

    // Termina a sessão de forma segura
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();      // Destrói os dados da sessão na tabela sessions
        $request->session()->regenerateToken(); // Gera novo token CSRF

        return redirect('/');
    }
}