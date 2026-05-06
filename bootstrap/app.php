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
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'status' => \App\Http\Middleware\StatusMiddleware::class,
            'pet.status' => \App\Http\Middleware\PetStatusMiddleware::class,
            'owner.status' => \App\Http\Middleware\OwnerStatusMiddleware::class,
        ]);

        // $middleware->redirectUsersTo(function () {
        //     if (auth()->user()?->role === 'super_admin') {
        //         return route('kelola-akun');
        //     }
        //     return route('dashboard');
        // });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
