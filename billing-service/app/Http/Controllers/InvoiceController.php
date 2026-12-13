<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Http\Requests\StoreInvoiceRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\ConnectionException;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('items')->get();

        return response()->json($invoices, 200);
    }

    public function show($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);

        return response()->json($invoice, 200);
    }

    public function store(StoreInvoiceRequest $request)
    {
        $data = $request->validated();

        $user = $request->attributes->get('auth_user');

        // Check cashier authentication data
        if (!is_array($user) || !isset($user['id'])) {
            return response()->json([
                'message' => 'Unable to identify cashier'
            ], 401);
        }

        // Prevent duplicate invoices
        if (Invoice::where('order_id', $data['order_id'])->exists()) {
            return response()->json([
                'message' => 'An invoice already exists for this order'
            ], 409);
        }

        // Connect to Order Service
        try {
            $response = Http::withToken($request->bearerToken())
                ->acceptJson()
                ->timeout(5)
                ->get(
                    rtrim(config('services.order.url'), '/') .
                    '/api/orders/' . $data['order_id']
                );

        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Order service unavailable'
            ], 503);
        }

        if ($response->status() === 404) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        if (!$response->successful()) {
            return response()->json([
                'message' => 'Unable to retrieve order',
                'order_service_status' => $response->status()
            ], 502);
        }

        // Order Service returns the order inside data
        $order = $response->json('data');

        if (
            !is_array($order) ||
            !isset($order['id'], $order['status']) ||
            !isset($order['items']) ||
            !is_array($order['items'])
        ) {
            return response()->json([
                'message' => 'Invalid order data received'
            ], 502);
        }

        // Only Served orders can be invoiced
        if ($order['status'] !== 'Served') {
            return response()->json([
                'message' => 'Only served orders can be invoiced',
                'order_status' => $order['status']
            ], 409);
        }

        if ((int) $order['id'] !== (int) $data['order_id']) {
            return response()->json([
                'message' => 'Order ID mismatch'
            ], 502);
        }

        if (count($order['items']) === 0) {
            return response()->json([
                'message' => 'Order has no items'
            ], 422);
        }

        // Calculate subtotal and prepare invoice items
        $subtotal = 0;
        $items = [];

        foreach ($order['items'] as $item) {

            if (
                !isset($item['name'], $item['price'], $item['quantity']) ||
                !is_numeric($item['price']) ||
                !is_numeric($item['quantity']) ||
                (int) $item['quantity'] < 1 ||
                (float) $item['price'] < 0
            ) {
                return response()->json([
                    'message' => 'Invalid item data received from Order service'
                ], 502);
            }

            $quantity = (int) $item['quantity'];
            $unitPrice = (float) $item['price'];

            $itemTotal = round($quantity * $unitPrice, 2);

            $subtotal += $itemTotal;

            $items[] = [
                'item_name' => $item['name'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total' => $itemTotal
            ];
        }

        $subtotal = round($subtotal, 2);

        // Calculate discount
        $discount = round(
            $subtotal * $data['discount'] / 100,
            2
        );

        // Calculate 15% tax
        $tax = round(
            ($subtotal - $discount) * 0.15,
            2
        );

        $total = round(
            $subtotal - $discount + $tax,
            2
        );

        // Create invoice and items in one transaction
        $invoice = DB::transaction(function () use (
            $data,
            $user,
            $subtotal,
            $discount,
            $tax,
            $total,
            $items
        ) {
            $invoice = Invoice::create([
                'order_id' => $data['order_id'],
                'cashier_id' => $user['id'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'status' => 'unpaid'
            ]);

            foreach ($items as $item) {
                $invoice->items()->create($item);
            }

            return $invoice;
        });

        return response()->json(
            $invoice->load('items'),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        if ($invoice->status != 'unpaid') {
            return response()->json([
                'message' => 'Invoice cannot be updated'
            ], 400);
        }

        $data = $request->validate([
            'discount' => 'required|numeric|min:0|max:100'
        ]);

        $data['discount'] = round(
            $invoice->subtotal * $data['discount'] / 100,
            2
        );

        $data['tax'] = round(
            ($invoice->subtotal - $data['discount']) * 0.15,
            2
        );

        $data['total'] = round(
            $invoice->subtotal - $data['discount'] + $data['tax'],
            2
        );

        $invoice->update($data);

        return response()->json($invoice, 200);
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);

        if ($invoice->status != 'unpaid') {
            return response()->json([
                'message' => 'Invoice cannot be cancelled'
            ], 400);
        }

        $invoice->update([
            'status' => 'void'
        ]);

        return response()->json([
            'message' => 'Invoice cancelled successfully'
        ], 200);
    }
}
