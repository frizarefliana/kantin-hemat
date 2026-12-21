
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('makanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('toko_id')->constrained('tokos')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategoris')->restrictOnDelete();
            $table->string('nama_makanan', 100);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_asli', 12, 2);
            $table->decimal('harga_diskon', 12, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->time('batas_jam_ambil');
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('makanans');
    }
};
