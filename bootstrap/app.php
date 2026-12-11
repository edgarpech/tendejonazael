<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // "lang" la escribe el navegador (selector ES/EN) y el servidor la lee para el blog.
        $middleware->encryptCookies(except: ['lang']);
        // Eventos anónimos de navegador (sendBeacon): no llevan token CSRF y no modifican nada sensible.
        $middleware->validateCsrfTokens(except: ['t']);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->append(\App\Http\Middleware\RemoveIndexPhp::class);
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'api.token' => \App\Http\Middleware\ApiToken::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
