<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Invoice;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::all();

        return response()->json($payments, 200);
    }

    public function show($id)
    {
        $payment = Payment::findOrFail($id);

        return response()->json($payment, 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'method' => 'required|in:cash,card'
        ]);

        $invoice = Invoice::findOrFail($data['invoice_id']);

        if ($invoice->status != 'unpaid') {
            return response()->json([
                'message' => 'Invoice cannot be paid'
            ], 400);
        }

        $data['amount'] = $invoice->total;

        $data['paid_at'] = now();

        $payment = Payment::create($data);

        $invoice->update([
            'status' => 'paid'
        ]);

        return response()->json($payment, 201);
    }
}
