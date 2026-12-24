<?php

namespace Tests\Feature;

use App\Models\Makanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TampilanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_beranda_tetap_terbuka_tanpa_data(): void
    {
        $this->get('/')->assertOk()->assertSee('Cara pesan');
    }

    public function test_beranda_hanya_menampilkan_makanan_yang_tersedia(): void
    {
        $this->seed();

        // Stok Rice Bowl pada data contoh adalah 0.
        $this->get('/')->assertOk()->assertSee('Nasi Ayam Bakar')->assertDontSee('Rice Bowl Sambal Matah');
    }

    public function test_semua_foto_bawaan_ada_di_proyek(): void
    {
        $this->seed();

        foreach (Makanan::pluck('foto') as $foto) {
            $this->assertFileExists(public_path($foto));
        }
        foreach (config('galeri') as [$berkas]) {
            $this->assertFileExists(public_path("images/gallery/{$berkas}.webp"));
        }
    }

    public function test_halaman_kelola_terbuka_untuk_penjual(): void
    {
        $this->seed();
        $penjual = User::where('email', 'penjual1@kantinhemat.test')->first();
        $makanan = $penjual->toko->makanans()->first();

        $this->actingAs($penjual);
        foreach (['/toko-saya', '/makanan-saya', '/makanan-saya/create', "/makanan-saya/{$makanan->id}/edit"] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_harga_asli_dicoret_dan_harga_diskon_terlihat(): void
    {
        $this->seed();
        $makanan = Makanan::where('nama_makanan', 'Nasi Ayam Bakar')->first(); // 22.000 menjadi 14.000

        foreach (['/', '/makanan?q=Nasi+Ayam+Bakar', "/makanan/{$makanan->id}"] as $url) {
            $this->get($url)->assertSeeInOrder(['<s ', 'Rp22.000</s>', 'text-diskon', 'Rp14.000', 'Hemat 36%'], false);
        }

        // Tanpa potongan harga, tidak ada harga yang dicoret.
        $makanan->update(['harga_diskon' => 22000]);
        $this->get("/makanan/{$makanan->id}")->assertDontSee('</s>', false)->assertDontSee('Hemat 0%');
    }
}
