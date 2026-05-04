<?php

namespace App\Http\Controllers\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;

class AuditoriaMiddleware
{
    public function handle($request, Closure $next)
    {
        if (auth()->check()) {
            DB::statement("SET @usuario_actual = ?", [auth()->id()]);
            DB::statement("SET @ip_actual = ?", [$request->ip()]);
        }
        
        return $next($request);
    }
}