<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $role = $this->currentRole($request);

        if ($role === null || ! in_array($role, $roles, true)) {
            abort(403, __('messages.auth.forbidden'));
        }

        return $next($request);
    }

    // Phase 3: the role comes from Aseel's service (set by AuthenticateWithToken).
    // The fallback keeps the temporary web login working until we switch it off.
    private function currentRole(Request $request): ?string
    {
        return $request->attributes->get('auth_user')['role'] ?? $request->user()?->role;
    }
}
