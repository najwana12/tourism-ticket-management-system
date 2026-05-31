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
        Schema::table('objek_wisatas', function (Blueprint $table) {
            // Tambahkan kolom kapasitas_harian dengan nilai default
            $table->integer('kapasitas_harian')->default(100)->after('harga_tiket');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('objek_wisatas', function (Blueprint $table) {
            // Hapus kolom saat rollback
            $table->dropColumn('kapasitas_harian');
        });
    }
};