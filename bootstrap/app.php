<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Providers\AuthServiceProvider;
Use App\Providers\EventServiceProvider;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        AuthServiceProvider::class,
        EventServiceProvider::class,
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->validateCsrfTokens(except: [
            'webhooks/payments/*',
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SanitizeInputMiddleware::class,
        ]);

         $middleware->append([
        \App\Http\Middleware\SecurityHeaders::class,
        \App\Http\Middleware\ForceHttps::class,
    ]);
        // Register middleware aliases here
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'courier' => \App\Http\Middleware\CourierMiddleware::class,
            'customer' => \App\Http\Middleware\CustomerMiddleware::class,
            'rate_limit' => \App\Http\Middleware\RateLimitMiddleware::class,
            'sanitize_input' => \App\Http\Middleware\SanitizeInputMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
