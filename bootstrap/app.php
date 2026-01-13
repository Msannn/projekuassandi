<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware) {

        /*
        |--------------------------------------------------------------------------
        | ALIAS MIDDLEWARE
        |--------------------------------------------------------------------------
        */
        $middleware->alias([
            'auth'  => Authenticate::class,
            'guest' => RedirectIfAuthenticated::class,
            'role'  => \Spatie\Permission\Middleware\RoleMiddleware::class,
        ]);

        /*
        |--------------------------------------------------------------------------
        | FIX AUTH REDIRECT (LARAVEL 12 – FINAL)
        |--------------------------------------------------------------------------
        */

        // Kalau BELUM login → ke login
        Authenticate::redirectUsing(function ($request) {
            return route('login');
        });

        // Kalau SUDAH login tapi buka /login atau /register
        RedirectIfAuthenticated::redirectUsing(function ($request) {
            $user = auth()->user();

            if (! $user) {
                return null;
            }

            if ($user->hasRole('admin')) {
                return route('admin.dashboard');
            }

            if ($user->hasRole('pendaftar')) {
                return route('pendaftar.dashboard');
            }

            return '/';
        });
    })

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })

    ->create();
