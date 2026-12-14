<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Pinipigilan ang user na pumasok sa route na hindi para sa kanyang role.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->role !== $role) {
            abort(403, 'Wala kang pahintulot na buksan ang page na ito.');
        }

        return $next($request);
    }
}
