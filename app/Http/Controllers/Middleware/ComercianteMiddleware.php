<?php

namespace App\Http\Controllers\Middleware;
use Closure;
use Illuminate\Support\Facades\Auth;

class ComercianteMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión');
        }
        
        $user = Auth::user();
        
        if ($user->rol !== 'comerciante') {
            return redirect('/')->with('error', 'No tienes acceso a esta sección');
        }
        
        return $next($request);
    }
}