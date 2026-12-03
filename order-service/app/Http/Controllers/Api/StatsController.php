<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    // GET /api/stats   (admin only): used by the Admin dashboard
    public function __invoke()
    {
        $today = now()->toDateString();

        $byStatus = array_fill_keys(['New', 'Sent', 'Preparing', 'Ready', 'Served', 'Paid', 'Cancelled'], 0);
        foreach (Order::select('status', DB::raw('count(*) as c'))->groupBy('status')->get() as $row) {
            $byStatus[$row->status] = (int) $row->c;
        }

        // sales of the paid orders on one day
        $sales = function (string $date): float {
            return round((float) DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('orders.status', 'Paid')
                ->whereDate('orders.updated_at', $date)
                ->selectRaw('COALESCE(SUM(order_items.price * order_items.quantity), 0) as total')
                ->value('total'), 2);
        };

        $last7 = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $last7[] = ['date' => $date, 'total' => $sales($date)];
        }

        $top = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['New', 'Cancelled'])
            ->select('order_items.name', DB::raw('SUM(order_items.quantity) as quantity'))
            ->groupBy('order_items.menu_item_id', 'order_items.name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get();

        return response()->json([
            'service'            => 'order',
            'total_tables'       => RestaurantTable::count(),
            'active_tables'      => RestaurantTable::where('status', 'occupied')->count(),
            'total_orders'       => Order::count(),
            'orders_today'       => Order::whereDate('created_at', $today)->count(),
            'orders_by_status'   => $byStatus,
            'sales_today'        => $sales($today),
            'sales_last_7_days'  => $last7,
            'top_items'          => $top,
            'latest_orders'      => Order::with(['items', 'table'])->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
