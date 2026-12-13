<?php

use App\Http\Middleware\SetLocale;
use App\Http\Middleware\VerifyToken;
use App\Http\Middleware\WebAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // route middleware: verify.token:waiter,admin  (API: checks the token with the Admin Service)
        //                   web.auth:waiter            (web pages: checks the login session)
        $middleware->alias([
            'verify.token' => VerifyToken::class,
            'web.auth'     => WebAuth::class,
        ]);

        // language (en / ar) for the web pages
        $middleware->web(append: [SetLocale::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // every /api/* error (404, 422, ...) is returned as JSON
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });
    })->create();
