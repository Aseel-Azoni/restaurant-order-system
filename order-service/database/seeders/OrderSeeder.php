<?php

namespace Database\Seeders;

use App\Http\Controllers\Api\OrderController;
use App\Models\KitchenTicket;
use App\Models\Order;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

// Sample orders for the demo: 30 paid orders over the last 14 days, 2 cancelled, and one open order
// in each of the 5 open statuses. Menu items and the waiter id follow the Admin Service seeders
// (menu_items 1-7, waiter@example.com is user 2). Safe to run twice: it does nothing if orders exist.
class OrderSeeder extends Seeder
{
    private const WAITER_ID = 2;

    // [menu_item_id, name, price] as in the Admin Service MenuSeeder
    private const MENU = [
        [1, 'Grilled Chicken', 35.00],
        [2, 'Beef Burger', 28.00],
        [3, 'Kabsa', 32.00],
        [4, 'Orange Juice', 12.00],
        [5, 'Coffee', 10.00],
        [6, 'Cheesecake', 18.00],
        [7, 'Kunafa', 20.00],
    ];

    private const NOTES = [null, null, null, 'No onions', 'Extra sauce', 'Less sugar'];

    public function run(): void
    {
        if (Order::exists()) {
            return;
        }

        $tableIds = RestaurantTable::orderBy('id')->pluck('id')->all();

        if (! $tableIds) {
            return;
        }

        mt_srand(2026); // same sample data every time

        // 30 paid orders spread over the last 14 days (the last ones are today)
        for ($i = 0; $i < 30; $i++) {
            $daysAgo = (int) floor((29 - $i) / 2.2);
            $created = now()->subDays($daysAgo)->setTime(11 + ($i % 9), ($i * 7) % 60);

            $this->makeOrder($tableIds[$i % count($tableIds)], 'Paid', $created);
        }

        // 2 cancelled orders (cancelled while New, so no ticket)
        $this->makeOrder($tableIds[0], 'Cancelled', now()->subDays(3)->setTime(13, 5));
        $this->makeOrder($tableIds[1], 'Cancelled', now()->subDay()->setTime(19, 40));

        // one open order per open status, each on its own table
        foreach (['New', 'Sent', 'Preparing', 'Ready', 'Served'] as $n => $status) {
            $this->makeOrder($tableIds[$n], $status, now()->subMinutes(5 + $n * 4));
        }

        foreach ($tableIds as $id) {
            OrderController::syncTable($id); // tables with an open order become occupied
        }
    }

    private function makeOrder(int $tableId, string $status, $created): void
    {
        $order = new Order([
            'table_id'  => $tableId,
            'waiter_id' => self::WAITER_ID,
            'status'    => $status,
        ]);
        $order->created_at = $created;
        $order->updated_at = $created;
        $order->save();

        // 1 to 4 different items per order
        $lines = array_rand(self::MENU, mt_rand(1, 4));
        foreach ((array) $lines as $index) {
            [$id, $name, $price] = self::MENU[$index];

            $order->items()->create([
                'menu_item_id' => $id,
                'name'         => $name,
                'price'        => $price,
                'quantity'     => mt_rand(1, 3),
                'notes'        => self::NOTES[array_rand(self::NOTES)],
            ]);
        }

        // kitchen ticket: every order that was sent to the kitchen
        if (! in_array($status, ['New', 'Cancelled'], true)) {
            $ticket = ['order_id' => $order->id, 'status' => 'New'];

            if (in_array($status, ['Preparing', 'Ready', 'Served', 'Paid'], true)) {
                $ticket['status']     = 'Preparing';
                $ticket['started_at'] = (clone $created)->addMinutes(2);
            }
            if (in_array($status, ['Ready', 'Served', 'Paid'], true)) {
                $ticket['status']   = 'Ready';
                $ticket['ready_at'] = (clone $created)->addMinutes(2 + mt_rand(8, 20));
            }

            $t = new KitchenTicket($ticket);
            $t->created_at = $created;
            $t->updated_at = $created;
            $t->save();
        }
    }
}
