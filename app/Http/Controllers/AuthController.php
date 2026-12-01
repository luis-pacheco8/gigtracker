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

        if ($provider === 'spotify') {
            /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
            $driver = Socialite::driver('spotify');

            return $driver->scopes(['user-read-email'])->redirect();
        }

        return Socialite::driver($provider)->redirect();
    }

    // Passo 3 do OAuth: recebe os dados do Google/Spotify e inicia sessão
    public function callback(Request $request, string $provider)
    {
        abort_unless(in_array($provider, self::ALLOWED_PROVIDERS, true), 404);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            return redirect()
                ->route('login')
                ->with('error', 'Não foi possível autenticar via ' . ucfirst($provider) . ' neste momento (serviço indisponível ou cancelado). Tenta novamente ou usa o outro fornecedor.');
        }

        // 1. Procura pelo par (fornecedor + ID externo)
        $user = User::where('oauth_provider', $provider)
            ->where('oauth_id', $socialUser->getId())
            ->first();

        // 2. Se não encontrou, verifica se já existe conta com o mesmo e-mail (ex: Google -> Spotify)
        if (! $user && $socialUser->getEmail()) {
            $user = User::where('email', $socialUser->getEmail())->first();
        }

        if ($user) {
            $user->update([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? $user->name,
                'avatar_url' => $socialUser->getAvatar() ?? $user->avatar_url,
            ]);
        } else {
            $user = User::create([
                'oauth_provider' => $provider,
                'oauth_id' => $socialUser->getId(),
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Utilizador',
                'email' => $socialUser->getEmail(),
                'avatar_url' => $socialUser->getAvatar(),
            ]);
        }

        // Se ainda não tiver @username, gera um único automaticamente
        if (! $user->username) {
            $base = Str::slug($user->name, '') ?: 'user';
            $user->update(['username' => $base . $user->id]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate(); // Proteção contra Session Fixation
        $request->session()->forget('url.intended');

        return redirect()->route('profile.show');
    }

    // Login rápido APENAS em ambiente local (bloqueado em produção no Azure!)
    public function devLogin(Request $request, User $user)
    {
        abort_unless(app()->environment('local'), 403);

        Auth::login($user, remember: true);
        $request->session()->regenerate();
        $request->session()->forget('url.intended');

        return redirect()->route('profile.show');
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