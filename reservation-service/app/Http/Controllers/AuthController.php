<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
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

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => __('messages.auth.invalid')])->onlyInput('email');
        }

        $request->session()->regenerate();

        // Admin goes to the dashboard, waiter goes to the reservations page.
        return redirect(
            $request->user()->role === 'admin'
                ? route('dashboard')
                : route('reservations.index')
        );
    }

    public function logout(Request $request)
    {
        $locale = $request->session()->get('locale');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Keep the chosen language after logout.
        if ($locale) {
            $request->session()->put('locale', $locale);
        }

        return redirect()->route('login');
    }
}
