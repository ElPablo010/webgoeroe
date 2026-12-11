<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

// De redirects uit de admin (HandleRedirects) hangt de package webgoeroe/core
// zelf aan de web-groep; zie config/core.php → middleware.
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Testsite: enkel zichtbaar na inloggen in de admin (SITE_REQUIRE_LOGIN).
        $middleware->web(append: [\App\Http\Middleware\RequireLogin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->expectsJson() || $request->is('api/*', 'mcp', 'mcp/*', 'omzetcheck', 'boeking', 'boeking/*', 'webhooks/*'),
        );
    })->create();
