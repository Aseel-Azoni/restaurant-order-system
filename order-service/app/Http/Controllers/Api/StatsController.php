<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    // GET /api/stats  (admin only): used by the Admin dashboard
    public function __invoke()
    {
        $byStatus = array_fill_keys(['New', 'Sent', 'Preparing', 'Ready', 'Served', 'Paid'], 0);
        foreach (Order::select('status', DB::raw('count(*) as c'))->groupBy('status')->get() as $row) {
            if (array_key_exists($row->status, $byStatus)) {
                $byStatus[$row->status] = (int) $row->c;
            }
        }

        $top = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['New', 'Cancelled'])
            ->select('order_items.name', DB::raw('SUM(order_items.quantity) as quantity'))
            ->groupBy('order_items.menu_item_id', 'order_items.name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get()
            ->map(fn ($r) => ['name' => $r->name, 'quantity' => (int) $r->quantity])
            ->values();

        $latest = Order::with(['items', 'table'])->orderByDesc('id')->limit(5)->get()
            ->map(fn ($o) => [
                'id'           => $o->id,
                'table_number' => optional($o->table)->number,
                'status'       => $o->status,
                'total'        => round((float) $o->items->sum(fn ($i) => $i->price * $i->quantity), 2),
                'created_at'   => $o->created_at->format('H:i'),
            ])->values();

        return response()->json([
            'orders_today'     => Order::whereDate('created_at', now()->toDateString())->count(),
            'active_tables'    => RestaurantTable::where('status', 'occupied')->count(),
            'orders_by_status' => $byStatus,
            'top_items'        => $top,
            'latest_orders'    => $latest,
        ]);
    }
}