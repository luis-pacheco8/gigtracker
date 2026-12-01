<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Só deixa avançar se estiver autenticado E tiver role = 'admin'
        if (! $request->user() || $request->user()->role !== 'admin') {
            abort(403, 'Acesso reservado a administradores do GigTracker.');
        }

        return $next($request);
    }
}