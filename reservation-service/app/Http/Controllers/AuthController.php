<?php

namespace App\Http\Controllers;

use App\Services\AdminServiceClient;
use Illuminate\Http\Request;
use RuntimeException;

class AuthController extends Controller
{
    // Roles that have pages in the Reservation Service.
    private const ALLOWED_ROLES = ['admin', 'waiter'];

    public function __construct(private AdminServiceClient $admin)
    {
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            $result = $this->admin->login($credentials['email'], $credentials['password']);
        } catch (RuntimeException) {

            return back()
                ->withErrors(['email' => __('messages.auth.service_unavailable')])
                ->onlyInput('email');
        }

        if (! $result) {
            return back()->withErrors(['email' => __('messages.auth.invalid')])->onlyInput('email');
        }

        // Chef and cashier have no pages here: revoke the token and refuse.
        if (! in_array($result['user']['role'], self::ALLOWED_ROLES, true)) {
            $this->admin->logout($result['token']);

            return back()->withErrors(['email' => __('messages.auth.forbidden')])->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('auth_user', $result['user']);
        $request->session()->put('auth_token', $result['token']);

        // Admin goes to the dashboard, waiter goes to the reservations page.
        return redirect(
            $result['user']['role'] === 'admin'
                ? route('dashboard')
                : route('reservations.index')
        );
    }

    public function logout(Request $request)
    {
        $locale = $request->session()->get('locale');


        if ($token = $request->session()->get('auth_token')) {
            $this->admin->logout($token);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Keep the chosen language after logout.
        if ($locale) {
            $request->session()->put('locale', $locale);
        }

        return redirect()->route('login');
    }
}