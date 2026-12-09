<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class VerifyToken
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(5)
                ->get(rtrim(config('services.admin.url'), '/') . '/api/me');

        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Admin service unavailable'
            ], 503);
        }

        if ($response->status() === 401) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Unable to verify token'
            ], 503);
        }

        $user = $response->json();

        if (! is_array($user) || ! isset($user['id'], $user['role'])) {
            return response()->json([
                'message' => 'Invalid authentication response'
            ], 503);
        }

        if ($roles && ! in_array($user['role'], $roles, true)) {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }

        $request->attributes->set('auth_user', $user);

        return $next($request);
    }
}
