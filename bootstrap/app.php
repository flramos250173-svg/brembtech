<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\TrackLastSeen;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Render terminates TLS at its proxy and forwards X-Forwarded-* headers.
        // Trusting them lets Laravel generate HTTPS URLs and secure cookies.
        $middleware->trustProxies(at: '*');

        $middleware->alias(['role' => EnsureRole::class]);
        $middleware->appendToGroup('web', TrackLastSeen::class);
        $middleware->validateCsrfTokens(except: ['logout']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $exception, Request $request) {
            if (!$request->isMethod('post') || !$request->routeIs('logout')) {
                return null;
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')->withCookie(
                cookie()->forget(
                    config('session.cookie'),
                    config('session.path'),
                    config('session.domain')
                )
            );
        });
    })->create();
