<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $t) => $t->string('role', 20)->default('mahasiswa'));
        Schema::create('tokos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('nama_toko', 100);
            $t->string('alamat');
            $t->string('kontak', 20);
            $t->string('jam_buka', 50);
            $t->string('foto')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }
    public function down(): void {
        Schema::dropIfExists('tokos');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
