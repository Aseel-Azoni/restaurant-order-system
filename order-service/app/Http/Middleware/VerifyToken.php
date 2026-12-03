<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VerifyToken
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        try {
            $response = Http::withToken($token)->acceptJson()->timeout(5)
                ->get(config('services.admin.url') . '/api/me');
        } catch (ConnectionException $e) {
            return response()->json(['message' => 'Admin service is unavailable'], 503);
        }

        if ($response->status() === 401) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if ($response->failed()) {
            return response()->json(['message' => 'Admin service error'], 503);
        }

        $user = $response->json();
        $user = is_array($user) && isset($user['data']) ? $user['data'] : $user;

        if (!is_array($user) || !isset($user['id'], $user['role'])) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if ($roles && !in_array($user['role'], $roles, true)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $request->attributes->set('auth_user', $user);

        return $next($request);
    }
}
