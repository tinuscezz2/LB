<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Tamu yang membuka halaman admin diarahkan ke halaman login
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Admin yang sudah login dan membuka /login diarahkan ke dashboard
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));

        // Header keamanan untuk semua halaman web
        $middleware->web(append: [
            \App\Http\Middleware\SecurityHeaders::class,
        ]);

        $middleware->alias([
            'role'          => \App\Http\Middleware\EnsureRole::class,
            'active'        => \App\Http\Middleware\EnsureAccountIsActive::class,
            'force.password'=> \App\Http\Middleware\ForcePasswordChange::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
