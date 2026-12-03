<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $users = [
        ['Aseel Admin',  'admin@example.com',   'admin'],
        ['Waiter User',  'waiter@example.com',  'waiter'],
        ['Chef User',    'chef@example.com',    'chef'],
        ['Cashier User', 'cashier@example.com', 'cashier'],
    ];

    foreach ($users as [$name, $email, $role]) {
        User::updateOrCreate(
            ['email' => $email],
            [
                'name'     => $name,
                'password' => Hash::make('password123'),
                'role_id'  => Role::where('name', $role)->first()->id,
            ]
        );
    }
}
}