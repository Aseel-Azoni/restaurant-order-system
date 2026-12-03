<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $seats = [1 => 2, 2 => 2, 3 => 4, 4 => 4, 5 => 4, 6 => 6, 7 => 6, 8 => 8, 9 => 2, 10 => 4];

        foreach ($seats as $number => $count) {
            RestaurantTable::updateOrCreate(['number' => $number], ['seats' => $count, 'status' => 'free']);
        }
    }
}
