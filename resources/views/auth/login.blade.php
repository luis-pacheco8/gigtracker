@extends('layouts.app')

@section('title', 'Entrar')

@section('content')
    <div class="mx-auto max-w-md rounded-2xl border border-white/10 bg-[#151024] p-8 shadow-2xl">
        {{-- Logótipo horizontal oficial do GigTracker --}}
        <div class="flex flex-col items-center text-center">
            <img src="{{ asset('images/logo-horizontal.png') }}"
                 alt="GigTracker"
                 class="h-12 w-auto rounded-lg">
            <h1 class="mt-5 text-2xl font-bold text-white">Bem-vindo de volta</h1>
            <p class="mt-1 text-sm text-gray-400">
                Entra sem passwords através da tua conta Google ou Spotify.
            </p>
        </div>

        {{-- Mensagem amigável se o fornecedor OAuth falhar ou o utilizador cancelar (UC01 A1) --}}
        @if (session('error'))
            <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-xs font-medium text-rose-300">
                {{ session('error') }}
            </div>
        @endif

        {{-- Botões OAuth 2.0 reais (Laravel Socialite) --}}
        <div class="mt-7 space-y-3">
            <a href="{{ route('auth.redirect', 'google') }}"
               class="flex w-full items-center justify-center gap-3 rounded-xl bg-white px-4 py-3 text-sm font-semibold text-gray-900 hover:bg-gray-100 transition">
                <span>Continuar com Google</span>
            </a>

            <a href="{{ route('auth.redirect', 'spotify') }}"
               class="flex w-full items-center justify-center gap-3 rounded-xl bg-[#1DB954] px-4 py-3 text-sm font-semibold text-black hover:bg-[#1ed760] transition">
                <span>Continuar com Spotify</span>
            </a>
        </div>

        {{-- Bloco de testes APENAS em ambiente local (desaparece automaticamente no Azure!) --}}
        @if($demoUsers->isNotEmpty())
            <div class="mt-8 border-t border-white/10 pt-5">
                <p class="text-center text-xs font-semibold uppercase tracking-wider text-violet-300">
                    Modo Local · Testar Perfis de Acesso
                </p>
                <div class="mt-3 space-y-2">
                    @foreach($demoUsers as $demoUser)
                        <form method="POST" action="{{ route('auth.dev-login', $demoUser) }}">
                            @csrf
                            <button type="submit"
                                    class="flex w-full items-center justify-between rounded-lg border border-white/10 bg-[#0B0813]/70 px-3 py-2 text-left text-xs text-gray-200 hover:border-violet-500/60 transition cursor-pointer">
                                <span>
                                    <strong>{{ $demoUser->name }}</strong>
                                    <span class="text-gray-400">({{ $demoUser->oauth_provider }})</span>
                                </span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $demoUser->role === 'admin' ? 'bg-fuchsia-500/20 text-fuchsia-300' : 'bg-white/10 text-gray-300' }}">
                                    {{ $demoUser->role }}
                                </span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection