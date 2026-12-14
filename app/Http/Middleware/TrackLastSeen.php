<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackLastSeen
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $routeName = $request->route()?->getName();

        if ($user && !in_array($routeName, ['login', 'logout'], true)) {
            $now = now();
            if (!$user->last_seen_at || $user->last_seen_at->lt($now->copy()->subMinute())) {
                $user->forceFill(['last_seen_at' => $now])->save();
            }

            $method = strtoupper($request->method());
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => in_array($method, ['GET', 'HEAD'], true) ? 'page_viewed' : 'action_submitted',
                'details' => $method . ' ' . ($routeName ?: $request->path()),
                'ip_address' => $request->ip(),
            ]);
        }

        return $next($request);
    }
}
