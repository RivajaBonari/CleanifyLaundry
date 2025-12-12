<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Ubah kolom status menjadi ENUM terbaru
        DB::statement("
            ALTER TABLE orders 
            MODIFY COLUMN status ENUM(
                'pending',
                'driver_assigned',
                'driver_on_the_way',
                'driver_arrived',
                'picked_up',
                'on_the_way_to_laundry',
                'laundry_received',
                'in_process',
                'ready_for_delivery',
                'on_delivery',
                'delivered',
                'completed'
            ) NOT NULL DEFAULT 'pending'
        ");
    }

    public function down()
    {
        // Kembalikan ke ENUM lama jika rollback
        DB::statement("
            ALTER TABLE orders 
            MODIFY COLUMN status ENUM(
                'pending',
                'picked_up',
                'in_process',
                'delivered',
                'completed'
            ) NOT NULL DEFAULT 'pending'
        ");
    }
};
