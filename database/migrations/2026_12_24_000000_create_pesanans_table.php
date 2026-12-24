<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            // Token unik dari form, supaya form yang terkirim dua kali tidak membuat dua pesanan.
            $table->uuid('token')->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('makanan_id')->constrained('makanans')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            // Harga dicatat saat memesan, jadi riwayat tidak berubah ketika penjual mengganti harga.
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('total_harga', 14, 2);
            $table->string('status', 20)->default('menunggu')->index();
            // Diisi saat makanan diserahkan.
            $table->dateTime('waktu_ambil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
