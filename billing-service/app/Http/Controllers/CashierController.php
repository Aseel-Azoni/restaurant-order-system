<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Requests\StorePaymentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class CashierController extends Controller
{
    public function dashboard(Request $request)
    {
        if (!$request->session()->has('token') ||
            $request->session()->get('user.role') !== 'cashier') {
            return redirect('/login');
        }

        $todayRevenue = Payment::whereDate('paid_at', today())
            ->sum('amount');

        $unpaidInvoices = Invoice::where('status', 'unpaid')
            ->count();

        $paymentsCount = Payment::whereDate('paid_at', today())
            ->count();

        $cashTotal = Payment::whereDate('paid_at', today())
            ->where('method', 'cash')
            ->sum('amount');

        $cardTotal = Payment::whereDate('paid_at', today())
            ->where('method', 'card')
            ->sum('amount');

        $latestInvoices = Invoice::orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayRevenue',
            'unpaidInvoices',
            'paymentsCount',
            'cashTotal',
            'cardTotal',
            'latestInvoices'
        ));
    }

    public function orders(Request $request)
    {
        if (!$request->session()->has('token') ||
            $request->session()->get('user.role') !== 'cashier') {
            return redirect('/login');
        }

        $orders = collect();
        $error = null;
        $page = 1;

        try {
            do {
                $response = Http::withToken(session('token'))
                    ->acceptJson()
                    ->timeout(5)
                    ->get(
                        rtrim(config('services.order.url'), '/') . '/api/orders',
                        [
                            'status' => 'Served',
                            'page' => $page
                        ]
                    );

                if (!$response->successful()) {
                    $error = 'Unable to retrieve orders.';
                    break;
                }

                $orders = $orders->concat(
                    collect($response->json('data', []))
                        ->where('status', 'Served')
                );

                $lastPage = (int) $response->json(
                    'meta.last_page',
                    $response->json('last_page', 1)
                );

                $page++;

            } while ($page <= $lastPage);

        } catch (ConnectionException $e) {
            $error = 'Order service is unavailable.';
        }

        $orders = $orders->unique('id')->values();

        $existingInvoices = Invoice::whereIn(
            'order_id',
            $orders->pluck('id')
        )->get()->keyBy('order_id');

        return view('cashier.orders', compact(
            'orders',
            'error',
            'existingInvoices'
        ));
    }

    public function invoices(Request $request)
    {
        if (!$request->session()->has('token') ||
            $request->session()->get('user.role') !== 'cashier') {
            return redirect('/login');
        }

        $query = Invoice::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('order_id', $search);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        return view('cashier.invoices', compact('invoices'));
    }

    public function showInvoice(Request $request, $id)
    {
        if (!$request->session()->has('token') ||
            $request->session()->get('user.role') !== 'cashier') {
            return redirect('/login');
        }

        $invoice = Invoice::with(['items', 'payment'])
            ->findOrFail($id);

        return view('cashier.invoice-details', compact('invoice'));
    }

    public function createInvoice(Request $request, $orderId)
    {
        if (!$request->session()->has('token') ||
            $request->session()->get('user.role') !== 'cashier') {
            return redirect('/login');
        }

        $existingInvoice = Invoice::where('order_id', $orderId)
            ->first();

        if ($existingInvoice) {
            return redirect('/invoices/' . $existingInvoice->id);
        }

        try {
            $response = Http::withToken(session('token'))
                ->acceptJson()
                ->timeout(5)
                ->get(rtrim(config('services.order.url'), '/') . '/api/orders/' . $orderId);

            if (!$response->successful()) {
                return redirect('/orders')
                    ->with('error', 'Unable to retrieve order.');
            }

            $order = $response->json('data');

            if (!is_array($order) ||
                ($order['status'] ?? null) !== 'Served' ||
                empty($order['items'])) {

                return redirect('/orders')
                    ->with('error', 'Order is not ready for billing.');
            }

            $subtotal = 0;

            foreach ($order['items'] as $item) {
                $subtotal += round($item['price'] * $item['quantity'], 2);
            }

            $subtotal = round($subtotal, 2);

            return view('cashier.create-invoice', compact(
                'order',
                'subtotal'
            ));

        } catch (ConnectionException $e) {
            return redirect('/orders')
                ->with('error', 'Order service is unavailable.');
        }
    }

    public function storeInvoice(StoreInvoiceRequest $request)
    {
        $response = app(InvoiceController::class)->store($request);

        $data = $response->getData(true);

        if ($response->getStatusCode() === 201) {
            return redirect('/invoices/' . $data['id'])
                ->with('success', 'Invoice created successfully.');
        }

        return back()
            ->withInput()
            ->with('error', $data['message'] ?? 'Unable to create invoice.');
    }

    public function updateDiscount(UpdateInvoiceRequest $request, $id)
    {
        $response = app(InvoiceController::class)
            ->update($request, $id);

        $data = $response->getData(true);

        if ($response->getStatusCode() === 200) {
            return redirect('/invoices/' . $id)
                ->with('success', 'Discount updated successfully.');
        }

        return back()
            ->withInput()
            ->with('error', $data['message'] ?? 'Unable to update discount.');
    }

    public function voidInvoice($id)
    {
        $response = app(InvoiceController::class)
            ->destroy($id);

        $data = $response->getData(true);

        if ($response->getStatusCode() === 200) {
            return redirect('/invoices/' . $id)
                ->with('success', 'Invoice cancelled successfully.');
        }

        return back()
            ->with('error', $data['message'] ?? 'Unable to cancel invoice.');
    }

    public function storePayment(StorePaymentRequest $request)
    {
        $response = app(PaymentController::class)
            ->store($request);

        $data = $response->getData(true);

        if ($response->getStatusCode() === 201) {
            return redirect('/invoices/' . $request->invoice_id)
                ->with('success', 'Payment completed successfully.');
        }

        return back()
            ->with('error', $data['message'] ?? 'Unable to complete payment.');
    }

    public function payments(Request $request)
    {
        if (!$request->session()->has('token') ||
            $request->session()->get('user.role') !== 'cashier') {
            return redirect('/login');
        }

        $totalPayments = Payment::sum('amount');

        $cashPayments = Payment::where('method', 'cash')
            ->sum('amount');

        $cardPayments = Payment::where('method', 'card')
            ->sum('amount');

        $query = Payment::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('invoice_id', $search);
            });
        }

        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        $payments = $query->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        return view('cashier.payments', compact(
            'payments',
            'totalPayments',
            'cashPayments',
            'cardPayments'
        ));
    }
}