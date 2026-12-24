<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Makanan;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerbaikanDasarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_seeder_mengisi_kategori_dan_aman_dijalankan_dua_kali(): void
    {
        $this->seed();
        $jumlah = [Kategori::count(), Toko::count(), Makanan::count(), User::count()];

        $this->seed();

        $this->assertSame([5, 4, 16, 7], $jumlah);
        $this->assertSame($jumlah, [Kategori::count(), Toko::count(), Makanan::count(), User::count()]);
    }

    public function test_detail_toko_menampilkan_makanannya_saja(): void
    {
        $this->seed();
        $toko = Toko::where('nama_toko', 'Kuah Hangat')->first();

        $this->get(route('toko.show', $toko))->assertOk()->assertSee('Soto Ayam')->assertDontSee('Takoyaki');
    }

    public function test_pencarian_dengan_nilai_aneh_tidak_error(): void
    {
        $this->get('/makanan?q[]=a&kategori_id[]=1')->assertOk();
        $this->get('/toko?q[]=a')->assertOk();
    }

    public function test_pencarian_toko_dengan_angka_nol(): void
    {
        $this->seed();

        $this->get('/toko?q=0')->assertOk()->assertDontSee('Kuah Hangat');
    }
}
