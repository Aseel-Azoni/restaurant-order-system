<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

// Web pages of the Order Service (login + waiter and chef dashboards).
// The login is done by the Admin Service; the pages read their data through
// this service's own REST API with the same token.
class WebController extends Controller
{
    public function loginForm()
    {
        if (session('user') && session('api_token')) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        try {
            $response = Http::acceptJson()->timeout(5)
                ->post(rtrim(config('services.admin.url'), '/') . '/api/login', $data);
        } catch (ConnectionException $e) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => __('app.admin_unavailable')]);
        }

        if ($response->failed() || ! $response->json('token')) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => __('app.invalid_credentials')]);
        }

        $request->session()->regenerate();
        session([
            'api_token' => $response->json('token'),
            'user'      => $response->json('user'),
        ]);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        if (session('api_token')) {
            try {
                Http::withToken(session('api_token'))->acceptJson()->timeout(3)
                    ->post(rtrim(config('services.admin.url'), '/') . '/api/logout');
            } catch (\Throwable $e) {
                // the token is removed from this session anyway
            }
        }

        $request->session()->forget(['api_token', 'user']);

        return redirect()->route('login');
    }

    // used by the pages when the API answers 401 (token expired or revoked)
    public function relogin(Request $request)
    {
        $request->session()->forget(['api_token', 'user']);

        return redirect()->route('login');
    }

    public function home()
    {
        $user = session('user');

        if (! $user || ! session('api_token')) {
            return redirect()->route('login');
        }

        return match ($user['role']) {
            'waiter' => redirect()->route('waiter'),
            'chef'   => redirect()->route('chef'),
            'admin'  => redirect()->away(rtrim(config('services.admin.url'), '/') . '/home'),
            default  => view('no_dashboard'),
        };
    }

    public function waiter()
    {
        return view('waiter', ['token' => session('api_token'), 'me' => session('user')]);
    }

    public function chef()
    {
        return view('chef', ['token' => session('api_token'), 'me' => session('user')]);
    }
}
