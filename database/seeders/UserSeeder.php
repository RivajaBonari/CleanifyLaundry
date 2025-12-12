<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@cleanify.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'Mitra Laundry',
            'email' => 'mitra@cleanify.com',
            'password' => Hash::make('mitra123'),
            'role' => 'mitra',
            'phone' => '081234567891',
        ]);

        User::create([
            'name' => 'Driver Cleanify',
            'email' => 'driver@cleanify.com',
            'password' => Hash::make('driver123'),
            'role' => 'driver',
            'phone' => '081234567892',
        ]);

        User::create([
            'name' => 'Customer Biasa',
            'email' => 'customer@cleanify.com',
            'password' => Hash::make('customer123'),
            'role' => 'customer',
            'phone' => '081234567893',
        ]);
    }
}
