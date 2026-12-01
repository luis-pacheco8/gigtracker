<!DOCTYPE html>
<html lang="pt" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Início') — GigTracker</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">

    {{-- O Vite injeta automaticamente o Tailwind CSS e o JS do projeto --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0B0813] text-gray-100 antialiased flex flex-col">

    {{-- Barra de Navegação Principal --}}
    <header class="sticky top-0 z-50 border-b border-white/10 bg-[#0B0813]/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            {{-- Marca / Logótipo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 text-lg font-bold tracking-tight text-white">
                <img src="{{ asset('images/logo-icon.png') }}"
                     alt="GigTracker"
                     class="h-10 w-10 rounded-lg object-cover border border-violet-500/30">
                <span>Gig<span class="bg-gradient-to-r from-violet-400 to-fuchsia-400 bg-clip-text text-transparent">Tracker</span></span>
            </a>

            {{-- Links de Navegação --}}
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-300">
                <a href="{{ route('home') }}" class="hover:text-white transition">Início</a>
                <a href="#" class="hover:text-white transition">Passaporte</a>
                <a href="#" class="hover:text-white transition">Mapa &amp; IA</a>
                <a href="#" class="hover:text-white transition">Wrapped</a>
                <a href="#" class="hover:text-white transition">Amigos</a>
            </nav>

            {{-- Ação Direita: muda dinamicamente consoante o estado da sessão --}}
            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-lg border border-fuchsia-500/40 bg-fuchsia-500/15 px-3 py-1.5 text-xs font-semibold text-fuchsia-300 hover:bg-fuchsia-500/25 transition">
                            Admin
                        </a>
                    @endif

                    <a href="{{ route('profile.show') }}"
                       class="text-sm font-medium text-gray-200 hover:text-violet-300 transition">
                        {{ auth()->user()->name }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-lg border border-white/15 px-3 py-1.5 text-xs font-semibold text-gray-300 hover:bg-white/10 transition cursor-pointer">
                            Sair
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-violet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-500 transition">
                        Entrar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Conteúdo específico de cada página --}}
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        @yield('content')
    </main>

    {{-- Rodapé --}}
    <footer class="border-t border-white/10 py-6 text-center text-xs text-gray-500">
        &copy; {{ date('Y') }} GigTracker — O teu passaporte digital de concertos
    </footer>

</body>
</html>