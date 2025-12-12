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
        Schema::table('users', function (Blueprint $table) {
            // Lokasi user (untuk penjemputan driver)
            $table->double('latitude')->nullable()->after('phone');
            $table->double('longitude')->nullable()->after('latitude');

            // Foto profil user
            $table->string('avatar')->nullable()->after('photos');

            // Dokumen KTP (khusus customer/mitra)
            $table->string('ktp')->nullable()->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'avatar', 'ktp']);
        });
    }
};
