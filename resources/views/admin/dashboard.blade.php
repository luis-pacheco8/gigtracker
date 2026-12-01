@extends('layouts.app')

@section('title', 'Painel de Administração')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-block rounded-full border border-fuchsia-500/40 bg-fuchsia-500/15 px-3 py-1 text-xs font-semibold text-fuchsia-300">
                    Área Restrita · Middleware auth + admin
                </span>
                <h1 class="mt-3 text-2xl md:text-3xl font-extrabold text-white">Painel de Administração</h1>
                <p class="mt-1 text-sm text-gray-400">
                    Visão global da base de dados MySQL e controlo de papéis do GigTracker.
                </p>
            </div>
        </div>

        {{-- Métricas globais da BD --}}
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-white/10 bg-[#151024] p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Utilizadores</p>
                <p class="mt-2 text-3xl font-bold text-white">{{ $totals['users'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#151024] p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Concertos</p>
                <p class="mt-2 text-3xl font-bold text-violet-400">{{ $totals['events'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#151024] p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Bilhetes</p>
                <p class="mt-2 text-3xl font-bold text-fuchsia-400">{{ $totals['tickets'] }}</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-[#151024] p-5">
                <p class="text-xs uppercase tracking-wider text-gray-400">Avaliações Álbuns</p>
                <p class="mt-2 text-3xl font-bold text-emerald-400">{{ $totals['ratings'] }}</p>
            </div>
        </div>

        {{-- Tabela de Utilizadores e Papéis --}}
        <section class="rounded-2xl border border-white/10 bg-[#151024] p-6 shadow-xl overflow-x-auto">
            <h2 class="text-lg font-bold text-white">Utilizadores Registados</h2>
            <table class="mt-4 w-full text-left text-sm">
                <thead class="border-b border-white/10 text-xs uppercase text-gray-400">
                    <tr>
                        <th class="py-3 pr-4">Nome</th>
                        <th class="py-3 pr-4">Username</th>
                        <th class="py-3 pr-4">Fornecedor OAuth</th>
                        <th class="py-3 pr-4">Papel</th>
                        <th class="py-3 text-right">Bilhetes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($users as $u)
                        <tr>
                            <td class="py-3 pr-4 font-medium text-white">{{ $u->name }}</td>
                            <td class="py-3 pr-4 text-violet-300">{{ '@' . $u->username }}</td>
                            <td class="py-3 pr-4 text-gray-300">{{ ucfirst($u->oauth_provider) }}</td>
                            <td class="py-3 pr-4">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-bold uppercase {{ $u->role === 'admin' ? 'bg-fuchsia-500/20 text-fuchsia-300' : 'bg-white/10 text-gray-300' }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-3 text-right font-semibold text-gray-200">{{ $u->tickets_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
@endsection