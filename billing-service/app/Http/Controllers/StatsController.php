<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Carbon\Carbon;

class StatsController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todaySales = Payment::whereDate('paid_at', $today)
            ->sum('amount');

        $salesLast7Days = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);

            $total = Payment::whereDate('paid_at', $date)
                ->sum('amount');

            $salesLast7Days[] = [
                'date' => $date->format('M d'),
                'total' => (float) $total
            ];
        }

        return response()->json([
            'today_sales' => (float) $todaySales,
            'sales_last_7_days' => $salesLast7Days
        ], 200);
    }
}
