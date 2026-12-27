<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            // Dipilih mahasiswa saat memesan, dipastikan penjual saat pembayaran diterima.
            $table->string('metode_bayar', 10)->default('tunai');
            // Hanya untuk tunai, dipakai menghitung kembalian.
            $table->decimal('uang_diterima', 14, 2)->nullable();
            $table->dateTime('dibayar_pada')->nullable();
        });

        Schema::table('tokos', function (Blueprint $table) {
            // Gambar QRIS resmi milik toko.
            $table->string('qris')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tokos', fn (Blueprint $table) => $table->dropColumn('qris'));
        Schema::table('pesanans', fn (Blueprint $table) => $table->dropColumn(['metode_bayar', 'uang_diterima', 'dibayar_pada']));
    }
};
