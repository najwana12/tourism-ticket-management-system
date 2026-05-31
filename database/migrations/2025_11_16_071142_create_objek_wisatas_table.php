<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objek_wisatas', function (Blueprint $table) {
            $table->id('id_objek_wisata');
            $table->string('nama');
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->decimal('harga_tiket', 10, 2);
            $table->string('gambar');
            $table->time('jam_buka');
            $table->time('jam_tutup');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('objek_wisatas');
    }
};