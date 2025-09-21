<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        // Ajusta 'rol' si tu campo se llama diferente (por ejemplo 'role' o 'tipo')
        if (Auth::check() && Auth::user()->rol === 'admin') {
            return $next($request);
        }

        // Redirige si NO es admin o no está logueado
        return redirect('/login')->withErrors(['No tienes permisos de administrador.']);
    }
}