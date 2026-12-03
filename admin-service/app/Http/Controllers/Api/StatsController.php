<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Role;
use App\Models\User;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'service'          => 'admin',
            'total_users'      => User::count(),
            'users_by_role'    => Role::withCount('users')->get()
                                      ->pluck('users_count', 'name'),
            'total_categories' => Category::count(),
            'total_menu_items' => MenuItem::count(),
            'available_items'  => MenuItem::where('is_available', true)->count(),
        ]);
    }
}