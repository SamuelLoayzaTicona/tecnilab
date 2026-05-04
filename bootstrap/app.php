<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Controllers\Middleware\AdminMiddleware;
use App\Http\Controllers\Middleware\ComercianteMiddleware;
use App\Http\Controllers\Middleware\AuditoriaMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 🔥 MIDDLEWARE GLOBAL - se ejecuta en TODAS las peticiones
        $middleware->append(AuditoriaMiddleware::class);
        
        // 🔥 MIDDLEWARE ALIAS - para usar en rutas
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'comerciante' => ComercianteMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();