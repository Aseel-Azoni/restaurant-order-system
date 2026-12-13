<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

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

        if ($invoice->status !== 'unpaid') {
            return response()->json([
                'message' => 'Invoice cannot be paid'
            ], 400);
        }

        if (Payment::where('invoice_id', $invoice->id)->exists()) {
            return response()->json([
                'message' => 'Payment already exists for this invoice'
            ], 409);
        }

        try {
            $result = DB::transaction(function () use (
                $request,
                $data,
                $invoice
            ) {

                // Update Order Service status to Paid
                $response = Http::withToken($request->bearerToken())
                    ->acceptJson()
                    ->timeout(5)
                    ->patch(
                        rtrim(config('services.order.url'), '/') .
                        '/api/orders/' . $invoice->order_id . '/status',
                        [
                            'status' => 'Paid'
                        ]
                    );

                if (!$response->successful()) {
                    throw new RuntimeException(
                        'Order status update failed: HTTP ' .
                        $response->status()
                    );
                }

                // Create payment
                $payment = Payment::create([
                    'invoice_id' => $invoice->id,
                    'amount' => $invoice->total,
                    'method' => $data['method'],
                    'paid_at' => now()
                ]);

                // Update invoice status
                $invoice->update([
                    'status' => 'paid'
                ]);

                return $payment;
            });

        } catch (ConnectionException $e) {
            return response()->json([
                'message' => 'Order service unavailable. Payment was not completed.'
            ], 503);

        } catch (RuntimeException $e) {
            return response()->json([
                'message' => 'Unable to update order status. Payment was not completed.',
                'details' => $e->getMessage()
            ], 502);
        }

        return response()->json([
            'message' => 'Payment completed successfully',
            'payment' => $result,
            'invoice_status' => 'paid',
            'order_status' => 'Paid'
        ], 201);
    }
}

