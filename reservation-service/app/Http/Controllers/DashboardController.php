<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $dashboard)
    {
        return view('dashboard', [
            'stats'     => $dashboard->summary(),
            'occupancy' => $dashboard->occupancyByDay(),
            'peakHours' => $dashboard->peakHours(),
        ]);
    }    
}
