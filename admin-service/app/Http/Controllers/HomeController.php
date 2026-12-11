<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(DashboardService $dashboard)
    {
        $user = auth()->user();

        if ($user->role->name !== 'admin') {
            return view('home');
        }

        return view('dashboard', ['data' => $dashboard->getData($user)]);
    }
}