<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Http\Requests\StoreInvoiceRequest;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::all();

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
        $data['cashier_id'] = $user['id'];

        $subtotal = 0;

        foreach ($data['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $data['subtotal'] = $subtotal;

        $data['discount'] = round($subtotal * $data['discount'] / 100, 2);

        $data['tax'] = round(($subtotal - $data['discount']) * 0.15, 2);

        $data['total'] = $subtotal - $data['discount'] + $data['tax'];

        $data['status'] = 'unpaid';

        $invoice = Invoice::create($data);

        foreach ($data['items'] as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'item_name' => $item['item_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price']
            ]);
        }

        return response()->json($invoice, 201);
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

        $data['discount'] = round($invoice->subtotal * $data['discount'] / 100, 2);

        $data['tax'] = round(($invoice->subtotal - $data['discount']) * 0.15, 2);

        $data['total'] = $invoice->subtotal - $data['discount'] + $data['tax'];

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
