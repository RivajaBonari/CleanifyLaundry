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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('item_name');                   // Nama layanan
            $table->integer('quantity');                  // Jumlah item/paket
            $table->decimal('price', 15, 2);              // Harga TOTAL untuk item ini
            $table->decimal('jumlah_kg', 10, 2)->nullable();  // Boleh null, admin yang isi
            $table->text('catatan')->nullable();          // Catatan opsional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
