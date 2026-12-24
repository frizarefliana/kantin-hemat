<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    // Aman dijalankan berulang kali.
    public function run(): void
    {
        $this->call(KategoriSeeder::class);

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => 'password', 'role' => 'mahasiswa'],
        );

        // Akun contoh memakai kata sandi umum, jadi tidak boleh ada di server sungguhan.
        if (! app()->isProduction()) {
            $this->call(DemoSeeder::class);
        }
    }
}
