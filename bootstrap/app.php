<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',

        // Default API routes are disabled.
        // api: __DIR__.'/../routes/api.php',

        commands: __DIR__.'/../routes/console.php',
        health: '/up',

        // Register API v1 routes.
        then: function () {

            Route::middleware('api')
                ->prefix('api/v1')
                ->group(base_path('routes/api_v1.php'));

        },
    )

    ->withMiddleware(function (Middleware $middleware): void {

        // Prevent API requests from redirecting to a login page.
        $middleware->redirectGuestsTo(
            fn (Request $request) =>
                $request->is('api/*') ? null : route('login')
        );

    })

    ->withExceptions(function (Exceptions $exceptions): void {

        // Always return JSON for API requests.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, \Throwable $exception) =>
                $request->is('api/*')
        );

    })

    ->create();
