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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();

            // Data Personal
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('address')->nullable();

            // Kendaraan
            $table->string('plate');

            // Dokumen
            $table->string('photo')->nullable()->default('default.png');
            $table->string('sim')->nullable();     // upload path
            $table->string('stnk')->nullable();    // upload path
            $table->string('ktp')->nullable();     // upload path

            // Status Driver
            $table->enum('status', ['pending', 'approved'])->default('pending');
            $table->string('password')->nullable();

            // Lokasi (untuk fitur cari driver terdekat)
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Status aktif (online/offline seperti ojol)
            $table->boolean('is_online')->default(false);

            // Untuk menandakan driver sedang mengambil order apa (opsional)
            $table->unsignedBigInteger('current_order_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
