<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Carbon;
use RuntimeException;

class BillingSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            throw new RuntimeException('Demo data is only allowed locally.');
        }

        $email = $this->command->ask('Cashier email', 'cashier@example.com');
        $password = $this->command->secret('Cashier password');

        $adminUrl = rtrim(config('services.admin.url'), '/');
        $orderUrl = rtrim(config('services.order.url'), '/');

        $login = Http::acceptJson()->timeout(10)
            ->post($adminUrl . '/api/login', [
                'email' => $email,
                'password' => $password,
            ])->throw();

        $token = $login->json('token');
        $cashier = $login->json('user');

        if (!$token || ($cashier['role'] ?? null) !== 'cashier') {
            throw new RuntimeException('Cashier login failed.');
        }

        $orders = [];
        $page = 1;

        do {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(10)
                ->get($orderUrl . '/api/orders', [
                    'status' => 'Paid',
                    'page' => $page,
                ])->throw();

            $data = $response->json();

            $orders = array_merge($orders, $data['data']);
            $lastPage = $data['last_page'];

            $page++;

        } while ($page <= $lastPage);

        $created = 0;
        $skipped = 0;

        foreach ($orders as $order) {

            if (
                $order['status'] !== 'Paid' ||
                empty($order['items']) ||
                Invoice::where('order_id', $order['id'])->exists()
            ) {
                $skipped++;
                continue;
            }

            DB::transaction(function () use ($order, $cashier) {

                $subtotal = 0;
                $items = [];

                foreach ($order['items'] as $item) {

                    $quantity = (int) $item['quantity'];
                    $price = (float) $item['price'];
                    $itemTotal = round($quantity * $price, 2);

                    $subtotal += $itemTotal;

                    $items[] = [
                        'item_name' => $item['name'],
                        'quantity' => $quantity,
                        'unit_price' => $price,
                        'total' => $itemTotal,
                    ];
                }

                $subtotal = round($subtotal, 2);
                $discount = 0;
                $tax = round($subtotal * 0.15, 2);
                $total = round($subtotal + $tax, 2);

                $date = Carbon::parse($order['created_at']);

                $invoice = new Invoice([
                    'order_id' => $order['id'],
                    'cashier_id' => $cashier['id'],
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total' => $total,
                    'status' => 'paid',
                ]);

                $invoice->created_at = $date;
                $invoice->updated_at = $date;
                $invoice->save();

                $invoice->items()->createMany($items);

                $payment = new Payment([
                    'invoice_id' => $invoice->id,
                    'amount' => $total,
                    'method' => $order['id'] % 2 === 0
                        ? 'cash'
                        : 'card',
                    'paid_at' => $date,
                ]);

                $payment->created_at = $date;
                $payment->updated_at = $date;
                $payment->save();
            });

            $created++;
        }

        $this->command->info("Paid orders found: " . count($orders));
        $this->command->info("Invoices and payments created: $created");
        $this->command->info("Orders skipped: $skipped");
    }
}