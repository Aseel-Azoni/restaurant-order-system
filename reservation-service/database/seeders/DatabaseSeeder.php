<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users live in the Admin Service (its own seeder creates one user per role).
        $this->call([
            RoomSeeder::class,
            ReservationSeeder::class,
            WaitingListSeeder::class,
        ]);
    }
}
