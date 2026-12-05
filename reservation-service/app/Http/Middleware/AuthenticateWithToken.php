<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\AdminServiceClient;
use RuntimeException;


class AuthenticateWithToken
{
    public function __construct(private AdminServiceClient $admin)
    {
    }

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['message' => 'Unauthenticated: missing token.'], 401);
        }

        try {
            $user = $this->admin->userFromToken($token);
        } catch (RuntimeException) {
            return response()->json(
                ['message' => 'Authentication service is unavailable. Please try again later.'],
                503
            );
        }

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        // Make the user and token available to controllers and to EnsureRole.
        $request->attributes->set('auth_user', $user);
        $request->attributes->set('auth_token', $token);
        
        return $next($request);
    }
}
