<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\ThemeMiddleware;
use App\Http\Middleware\VerifyGatewaySignature;
use Illuminate\Session\Middleware\StartSession;
use App\Http\Middleware\LocaleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register global middleware
        $middleware->append(StartSession::class);
        $middleware->append(ThemeMiddleware::class);
        $middleware->append(LocaleMiddleware::class);

        $middleware->alias([
        'verify.gateway.signature' => VerifyGatewaySignature::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
