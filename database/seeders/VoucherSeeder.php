<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run()
    {
        Voucher::create([
            'code' => 'DISKON10',
            'type' => 'percent',
            'value' => 10,
            'min_order' => 20000,
            'max_discount' => 10000,
            'quota' => 50,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(30),
            'active' => true
        ]);

        Voucher::create([
            'code' => 'HEMAT5000',
            'type' => 'fixed',
            'value' => 5000,
            'min_order' => 0,
            'max_discount' => null,
            'quota' => 100,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(60),
            'active' => true
        ]);
    }
}
