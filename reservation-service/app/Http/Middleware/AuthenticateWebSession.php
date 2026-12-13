<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Web pages: the user logged in through the Admin Service, and the
 * user + token are kept in the session. No local users table is used.
 */
class AuthenticateWebSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $user  = $request->session()->get('auth_user');
        $token = $request->session()->get('auth_token');

        if (! $user || ! $token) {
            return redirect()->route('login');
        }

        // Same attributes as the API middleware, so EnsureRole and the controllers
        // read the user in one way everywhere.
        $request->attributes->set('auth_user', $user);
        $request->attributes->set('auth_token', $token);

        // Available in every Blade view as $authUser.
        View::share('authUser', $user);


        return $next($request);
    }
}