<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tikets', function (Blueprint $table) {
            $table->string('invoice_number')->unique()->after('id_tiket'); // Nomor unik
            $table->foreignId('payment_method_id')->nullable()->after('id_objek_wisata')->constrained('payment_methods');
            $table->string('qr_code_path')->nullable()->after('bukti_pembayaran'); // Path ke gambar QR
        });
    }

    public function down(): void
    {
        Schema::table('tikets', function (Blueprint $table) {
            $table->dropForeign(['payment_method_id']);
            $table->dropColumn(['invoice_number', 'payment_method_id', 'qr_code_path']);
        });
    }
};