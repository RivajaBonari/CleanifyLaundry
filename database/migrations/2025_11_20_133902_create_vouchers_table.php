<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['percent', 'fixed']); // percent = %, fixed = potongan Rp
            $table->integer('value'); // ex: 10 (10%) atau 15000 (Rp 15.000)
            $table->integer('min_order')->default(0); // minimal pemesanan
            $table->integer('max_discount')->nullable(); // untuk percent, batasi potongan maksimal
            $table->integer('quota')->default(100); // berapa kali bisa dipakai
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
