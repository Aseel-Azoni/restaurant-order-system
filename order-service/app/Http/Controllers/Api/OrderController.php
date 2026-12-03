<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KitchenTicket;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RestaurantTable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    private function user(Request $request): array
    {
        return $request->attributes->get('auth_user');
    }

    private function fail(string $message, int $code = 422)
    {
        return response()->json(['message' => $message], $code);
    }

    private function full(Order $order): Order
    {
        return $order->load(['items', 'table', 'ticket']);
    }

    // a table is "occupied" while it has at least one open order, otherwise "free"
    public static function syncTable(int $tableId): void
    {
        $open = Order::where('table_id', $tableId)->whereIn('status', Order::OPEN)->exists();

        RestaurantTable::where('id', $tableId)->update(['status' => $open ? 'occupied' : 'free']);
    }

    // the waiter must own the order and it must still be New
    private function ownNewOrder(Request $request, Order $order)
    {
        if ((int) $order->waiter_id !== (int) $this->user($request)['id']) {
            return $this->fail('This order belongs to another waiter', 403);
        }

        if ($order->status !== 'New') {
            return $this->fail('The order can only be changed while it is New', 409);
        }

        return null;
    }

    // reads one menu item from the Admin Service (call #1) and returns the name and price to copy
    private function fetchMenuItem(Request $request, int $id): array
    {
        try {
            $res = Http::withToken($request->bearerToken())->acceptJson()->timeout(5)
                ->get(config('services.admin.url') . '/api/menu-items/' . $id);
        } catch (ConnectionException $e) {
            return ['error' => 'Admin service is unavailable'];
        }

        if ($res->status() === 404) {
            return ['error' => "Menu item $id not found"];
        }

        if ($res->failed()) {
            return ['error' => 'Cannot read the menu from the Admin service'];
        }

        $json = $res->json();
        $item = $json['data'] ?? $json;

        if (isset($item['is_available']) && !$item['is_available']) {
            return ['error' => "Menu item $id is not available"];
        }

        return ['item' => [
            'menu_item_id' => (int) ($item['id'] ?? $id),
            'name'         => $item['name_en'] ?? ($item['name'] ?? 'Item'),
            'price'        => $item['price'],
        ]];
    }

    // GET /api/orders   (all roles)   ?status= &table_id= &mine=1 &reservation_id=
    public function index(Request $request)
    {
        $query = Order::with(['items', 'table', 'ticket'])->orderByDesc('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('table_id')) {
            $query->where('table_id', $request->table_id);
        }
        if ($request->filled('reservation_id')) {
            $query->where('reservation_id', $request->reservation_id);
        }
        if ($request->boolean('mine')) {
            $query->where('waiter_id', $this->user($request)['id']);
        }

        return response()->json($query->paginate(15)->withQueryString());
    }

    // GET /api/orders/{id}   (all roles)
    public function show(Order $order)
    {
        return response()->json(['data' => $this->full($order)]);
    }

    // POST /api/orders   (waiter; also used by the Reservation Service at check-in)
    public function store(Request $request)
    {
        $data = $request->validate([
            'table_id'               => 'required|integer|exists:restaurant_tables,id',
            'reservation_id'         => 'nullable|integer',
            'items'                  => 'sometimes|array',
            'items.*.menu_item_id'   => 'required|integer',
            'items.*.quantity'       => 'sometimes|integer|min:1',
            'items.*.notes'          => 'nullable|string|max:255',
        ]);

        $lines = [];
        foreach ($data['items'] ?? [] as $row) {
            $result = $this->fetchMenuItem($request, (int) $row['menu_item_id']);

            if (isset($result['error'])) {
                return $this->fail($result['error']);
            }

            $lines[] = $result['item'] + ['quantity' => $row['quantity'] ?? 1, 'notes' => $row['notes'] ?? null];
        }

        $waiterId = (int) $this->user($request)['id'];

        $order = DB::transaction(function () use ($data, $lines, $waiterId) {
            $order = Order::create([
                'table_id'       => $data['table_id'],
                'waiter_id'      => $waiterId,
                'reservation_id' => $data['reservation_id'] ?? null,
                'status'         => 'New',
            ]);

            foreach ($lines as $line) {
                $order->items()->create($line);
            }

            self::syncTable($order->table_id);

            return $order;
        });

        return response()->json(['data' => $this->full($order)], 201);
    }

    // PUT/PATCH /api/orders/{id}   (waiter, own order, only while New): move the order to another table
    public function update(Request $request, Order $order)
    {
        if ($response = $this->ownNewOrder($request, $order)) {
            return $response;
        }

        $data = $request->validate(['table_id' => 'required|integer|exists:restaurant_tables,id']);

        $oldTable = $order->table_id;
        $order->update($data);
        self::syncTable($oldTable);
        self::syncTable($order->table_id);

        return response()->json(['data' => $this->full($order)]);
    }

    // DELETE /api/orders/{id}   (waiter, own order, only while New): cancel (the order is kept in the records)
    public function destroy(Request $request, Order $order)
    {
        if ($response = $this->ownNewOrder($request, $order)) {
            return $response;
        }

        $order->update(['status' => 'Cancelled']);
        self::syncTable($order->table_id);

        return response()->json(['message' => 'Order cancelled', 'data' => $this->full($order)]);
    }

    // POST /api/orders/{id}/items   (waiter, own order, only while New)
    public function addItem(Request $request, Order $order)
    {
        if ($response = $this->ownNewOrder($request, $order)) {
            return $response;
        }

        $data = $request->validate([
            'menu_item_id' => 'required|integer',
            'quantity'     => 'sometimes|integer|min:1',
            'notes'        => 'nullable|string|max:255',
        ]);

        $result = $this->fetchMenuItem($request, (int) $data['menu_item_id']);

        if (isset($result['error'])) {
            return $this->fail($result['error']);
        }

        $order->items()->create($result['item'] + ['quantity' => $data['quantity'] ?? 1, 'notes' => $data['notes'] ?? null]);

        return response()->json(['data' => $this->full($order->refresh())], 201);
    }

    // PUT/PATCH /api/orders/{id}/items/{item}   (waiter, own order, only while New): quantity and notes
    public function updateItem(Request $request, Order $order, OrderItem $item)
    {
        if ($response = $this->ownNewOrder($request, $order)) {
            return $response;
        }

        if ((int) $item->order_id !== (int) $order->id) {
            return $this->fail('Item not found in this order', 404);
        }

        $data = $request->validate([
            'quantity' => 'sometimes|integer|min:1',
            'notes'    => 'sometimes|nullable|string|max:255',
        ]);

        $item->update($data);

        return response()->json(['data' => $this->full($order->refresh())]);
    }

    // DELETE /api/orders/{id}/items/{item}   (waiter, own order, only while New)
    public function removeItem(Request $request, Order $order, OrderItem $item)
    {
        if ($response = $this->ownNewOrder($request, $order)) {
            return $response;
        }

        if ((int) $item->order_id !== (int) $order->id) {
            return $this->fail('Item not found in this order', 404);
        }

        $item->delete();

        return response()->json(['data' => $this->full($order->refresh())]);
    }

    // PATCH /api/orders/{id}/status   (waiter, cashier)
    //   waiter : New -> Sent (creates the kitchen ticket), New -> Cancelled, Ready -> Served
    //   cashier: Served -> Paid (the Billing Service calls this after the payment)
    // Preparing and Ready are set by the chef through the kitchen ticket (see TicketController)
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate(['status' => 'required|string']);

        $user = $this->user($request);
        $from = $order->status;
        $to   = $data['status'];

        $rules = [
            'waiter'  => ['New' => ['Sent', 'Cancelled'], 'Ready' => ['Served']],
            'cashier' => ['Served' => ['Paid']],
        ];

        if (!in_array($to, $rules[$user['role']][$from] ?? [], true)) {
            return $this->fail("The role {$user['role']} cannot change an order from $from to $to");
        }

        if ($user['role'] === 'waiter' && (int) $order->waiter_id !== (int) $user['id']) {
            return $this->fail('This order belongs to another waiter', 403);
        }

        if ($to === 'Sent' && $order->items()->count() === 0) {
            return $this->fail('Add at least one item before sending the order to the kitchen');
        }

        DB::transaction(function () use ($order, $to) {
            $order->update(['status' => $to]);

            if ($to === 'Sent') {
                KitchenTicket::create(['order_id' => $order->id, 'status' => 'New']);
            }

            self::syncTable($order->table_id);
        });

        return response()->json(['data' => $this->full($order->refresh())]);
    }
}
