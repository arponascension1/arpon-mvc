<?php


use Arpon\Cookie\Middleware\EncryptCookies;
use Arpon\Foundation\Application;
use Arpon\Foundation\Configuration\Exceptions;
use Arpon\Foundation\Configuration\Middleware;

use Arpon\Http\Middleware\VerifyCsrfToken;

return Application::configure(dirname(__DIR__))
    ->withRouting([
        'web' => __DIR__.'/../routes/web.php',
        'commands' => __DIR__.'/../routes/console.php',
        'health' => '/up',
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web([
            VerifyCsrfToken::class,
            EncryptCookies::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Custom exception handlers can be added here
        // Validation exceptions are handled automatically by the core
    })->create();
