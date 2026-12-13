<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Protects the web pages. The login itself is done by the Admin Service;
// here we only check that a user (and token) is stored in the session.
class WebAuth
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = session('user');

        if (! $user || ! session('api_token')) {
            return redirect()->route('login');
        }

        if ($roles && ! in_array($user['role'], $roles, true)) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
