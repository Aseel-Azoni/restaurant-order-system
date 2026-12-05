<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;

class StatsController extends Controller
{
    public function __invoke(DashboardService $dashboard)
    {
        return response()->json($dashboard->apiStats());
    }
}
