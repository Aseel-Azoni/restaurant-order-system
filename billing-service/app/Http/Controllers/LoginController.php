<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $response = Http::acceptJson()
                ->timeout(5)
                ->post(
                    rtrim(config('services.admin.url'), '/') . '/api/login',
                    $data
                );
        } catch (ConnectionException $e) {
            return back()->withErrors([
                'email' => __('Admin service unavailable.'),
            ])->withInput($request->only('email'));
        }

        if (!$response->successful()) {
            return back()->withErrors([
                'email' => __('Login failed.'),
            ])->withInput($request->only('email'));
        }

        $token = $response->json('token');
        $user = $response->json('user');

        if (!$token || !is_array($user) ||
            ($user['role'] ?? null) !== 'cashier') {
            return back()->withErrors([
                'email' => __('Only cashiers can access this portal.'),
            ]);
        }

        $request->session()->regenerate();

        $request->session()->put([
            'token' => $token,
            'user' => $user,
        ]);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
