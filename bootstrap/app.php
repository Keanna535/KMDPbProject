<?php

use App\Http\Middleware\DownForMaintenanceMW;
use App\Http\Middleware\MiddlewareOne;
use App\Http\Middleware\MiddlewareTwo;
use App\Http\Middleware\PromotionMW;
use App\Http\Middleware\RequireRole;
use App\Http\Middleware\SessionAuth;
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
        // Global middleware example
        $middleware->append([
            PromotionMW::class,
        ]);

        // Single middleware alias example
        $middleware->alias([
            'maintenance' => DownForMaintenanceMW::class,
            'session.auth' => SessionAuth::class,
            'role' => RequireRole::class,
        ]);

        // Group middleware example
        $middleware->group('group_middleware', [
            MiddlewareOne::class,
            MiddlewareTwo::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

