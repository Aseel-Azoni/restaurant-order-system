<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KitchenTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    // GET /api/tickets   (chef, waiter, admin)   ?status=New|Preparing|Ready
    public function index(Request $request)
    {
        $query = KitchenTicket::with(['order.items', 'order.table'])->orderBy('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json(['data' => $query->get()]);
    }

    // GET /api/tickets/stats   (chef, admin): numbers for the chef dashboard
    public function stats()
    {
        $counts = KitchenTicket::select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status');

        $durations = KitchenTicket::whereNotNull('started_at')->whereNotNull('ready_at')->get(['started_at', 'ready_at'])
            ->map(fn ($t) => abs($t->ready_at->timestamp - $t->started_at->timestamp));

        return response()->json([
            'new'                    => (int) ($counts['New'] ?? 0),
            'preparing'              => (int) ($counts['Preparing'] ?? 0),
            'ready'                  => (int) ($counts['Ready'] ?? 0),
            'completed_today'        => KitchenTicket::whereNotNull('ready_at')->whereDate('ready_at', now()->toDateString())->count(),
            'average_prep_minutes'   => $durations->count() ? round($durations->avg() / 60, 1) : 0,
        ]);
    }

    // GET /api/tickets/{id}
    public function show(KitchenTicket $ticket)
    {
        return response()->json(['data' => $ticket->load(['order.items', 'order.table'])]);
    }

    // PATCH /api/tickets/{id}/status   (chef): New -> Preparing -> Ready
    // the order status follows the ticket in the same step
    public function updateStatus(Request $request, KitchenTicket $ticket)
    {
        $data = $request->validate(['status' => 'required|in:Preparing,Ready']);

        $next = ['New' => 'Preparing', 'Preparing' => 'Ready'];

        if (($next[$ticket->status] ?? null) !== $data['status']) {
            return response()->json(['message' => "The ticket is {$ticket->status}. The order must be New -> Preparing -> Ready"], 422);
        }

        DB::transaction(function () use ($ticket, $data) {
            $times = $data['status'] === 'Preparing' ? ['started_at' => now()] : ['ready_at' => now()];

            $ticket->update(['status' => $data['status']] + $times);
            $ticket->order->update(['status' => $data['status']]);
        });

        return response()->json(['data' => $ticket->refresh()->load(['order.items', 'order.table'])]);
    }
}
