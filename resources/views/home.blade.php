@extends('layouts.app')

@section('title', 'Início')

@section('content')
    <section class="rounded-2xl border border-white/10 bg-[#151024] p-8 md:p-10 shadow-xl">
        <span class="inline-block rounded-full bg-violet-500/15 px-3 py-1 text-xs font-semibold text-violet-300 border border-violet-500/30">
            Sprint 0 · Protótipo Web em Construção
        </span>

        <h1 class="mt-4 text-3xl md:text-4xl font-extrabold tracking-tight text-white">
            O teu passaporte digital de concertos.
        </h1>

        <p class="mt-3 max-w-2xl text-gray-400">
            Regista os concertos onde estiveste, descobre setlists, explora o mapa musical e compara estatísticas com os teus amigos.
        </p>

        {{-- Cartões provisórios (no Sprint 1/3 estes números vêm do MySQL!) --}}
        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Concertos</p>
                <p class="mt-2 text-3xl font-bold text-white">0</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Artistas Vistos</p>
                <p class="mt-2 text-3xl font-bold text-violet-400">0</p>
            </div>
            <div class="rounded-xl border border-white/10 bg-[#0B0813]/70 p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Cidades</p>
                <p class="mt-2 text-3xl font-bold text-fuchsia-400">0</p>
            </div>
        </div>
    </section>
@endsection