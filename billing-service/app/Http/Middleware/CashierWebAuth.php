<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CashierWebAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->session()->get('token');

        if (!$token ||
            $request->session()->get('user.role') !== 'cashier') {
            return redirect('/login');
        }

        $request->headers->set(
            'Authorization',
            'Bearer ' . $token
        );

        return app(VerifyToken::class)
            ->handle($request, $next, 'cashier');
    }
}
