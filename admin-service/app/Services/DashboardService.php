<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;

class DashboardService
{
    public function getData(User $user): array
    {
        $mock = (bool) config('services.dashboard.use_mock');
        $token = $mock ? null : $user->createToken('dashboard');

        try {
            $order       = $mock ? $this->mockOrder() : $this->fetch('order', $token);
            $billing     = $mock ? $this->mockBilling() : $this->fetch('billing', $token);
            $reservation = $mock ? $this->mockReservation() : $this->fetch('reservation', $token);
        } finally {
            $token?->accessToken->delete();
        }

        return [
            'mock'        => $mock,
            'users'       => User::count(),
            'order'       => $order,
            'billing'     => $billing,
            'reservation' => $reservation,
        ];
    }

    private function fetch(string $service, $token): ?array
    {
        try {
            $response = Http::withToken($token->plainTextToken)
                ->acceptJson()
                ->timeout(3)
                ->get(config("services.$service.url") . '/api/stats');

            return $response->successful() ? $response->json() : null;
        } catch (\Throwable $e) {
            return null; // الخدمة طافية: الصفحة تكمل بدونها
        }
    }

    private function mockOrder(): array
    {
        return [
            'orders_today'     => 24,
            'active_tables'    => 6,
            'orders_by_status' => ['New' => 3, 'Sent' => 4, 'Preparing' => 5, 'Ready' => 2, 'Served' => 6, 'Paid' => 9],
            'top_items'        => [
                ['name' => 'Kabsa', 'quantity' => 42],
                ['name' => 'Grilled Chicken', 'quantity' => 35],
                ['name' => 'Beef Burger', 'quantity' => 28],
                ['name' => 'Coffee', 'quantity' => 25],
                ['name' => 'Kunafa', 'quantity' => 18],
            ],
            'latest_orders'    => [
                ['id' => 105, 'table_number' => 3, 'status' => 'Preparing', 'total' => 86.00, 'created_at' => '12:40'],
                ['id' => 104, 'table_number' => 1, 'status' => 'Served',    'total' => 54.50, 'created_at' => '12:25'],
                ['id' => 103, 'table_number' => 5, 'status' => 'Paid',      'total' => 120.00, 'created_at' => '12:10'],
            ],
        ];
    }

    private function mockBilling(): array
    {
        $totals = [1200, 1500, 900, 2100, 1750, 1980, 1850];
        $days = [];
        foreach ($totals as $i => $total) {
            $days[] = ['date' => now()->subDays(6 - $i)->format('M d'), 'total' => $total];
        }

        return ['today_sales' => 1850.50, 'sales_last_7_days' => $days];
    }

    private function mockReservation(): array
    {
        return ['today_reservations' => 8];
    }
}