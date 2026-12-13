<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            ['VIP 1', 8],
            ['VIP 2', 10],
            ['Family Room A', 6],
            ['Family Room B', 6],
            ['Meeting Room', 12],
            ['Terrace', 4],
        ];

        foreach ($rooms as [$name, $capacity]) {
            Room::updateOrCreate(['name' => $name], ['capacity' => $capacity, 'is_active' => true]);
        }
    }
}
