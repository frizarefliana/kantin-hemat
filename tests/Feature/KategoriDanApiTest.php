<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Makanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriDanApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function penjual(int $nomor): User
    {
        return User::where('email', "penjual{$nomor}@kantinhemat.test")->first();
    }

    public function test_crud_kategori(): void
    {
        $this->actingAs($this->penjual(1))->get('/kategori')->assertOk()->assertSee('Makanan Berat');
        $this->post('/kategori', ['nama_kategori' => 'Salad'])->assertSessionHasNoErrors();
        $this->post('/kategori', ['nama_kategori' => 'Salad'])->assertSessionHasErrors('nama_kategori');

        $salad = Kategori::where('nama_kategori', 'Salad')->first();
        $this->put("/kategori/{$salad->id}", ['nama_kategori' => 'Salad Buah'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('kategoris', ['nama_kategori' => 'Salad Buah']);
        $this->delete("/kategori/{$salad->id}");
        $this->assertModelMissing($salad);
    }

    public function test_kategori_yang_dipakai_dilindungi(): void
    {
        $berat = Kategori::where('nama_kategori', 'Makanan Berat')->first();

        $this->actingAs($this->penjual(1))->put("/kategori/{$berat->id}", ['nama_kategori' => 'X'])->assertSessionHas('error');
        $this->delete("/kategori/{$berat->id}")->assertSessionHas('error');
        $this->assertSame('Makanan Berat', $berat->fresh()->nama_kategori);
    }

    public function test_mahasiswa_tidak_bisa_mengelola_kategori(): void
    {
        $this->actingAs(User::where('role', 'mahasiswa')->first())->post('/kategori', ['nama_kategori' => 'Y'])->assertForbidden();
    }

    public function test_api_katalog(): void
    {
        $this->getJson('/api/makanan?per_page=5')->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 16)
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure(['data' => [['id', 'nama', 'harga_asli', 'harga_diskon', 'stok', 'tersedia', 'foto', 'kategori' => ['id', 'nama'], 'toko' => ['id', 'nama']]]]);

        $this->getJson('/api/makanan?q=soto')->assertJsonCount(1, 'data')->assertJsonPath('data.0.nama', 'Soto Ayam');
        $this->getJson('/api/makanan?tersedia=1')->assertJsonPath('meta.total', 15);
        $this->getJson('/api/kategori')->assertOk()->assertJsonCount(5, 'data');
    }

    public function test_api_detail_dan_stok(): void
    {
        $makanan = Makanan::where('nama_makanan', 'Bakso Kuah')->first();

        $this->getJson("/api/makanan/{$makanan->id}")->assertOk()->assertJsonPath('data.harga_diskon', 12000);
        $this->getJson("/api/makanan/{$makanan->id}/stok")->assertOk()->assertJsonPath('data.stok', 7);
    }

    public function test_api_error_konsisten_dan_tidak_membocorkan_detail(): void
    {
        $this->get('/api/makanan/99999')->assertNotFound()->assertExactJson(['success' => false, 'message' => 'Data tidak ditemukan.']);
        $this->get('/api/tidak-ada')->assertNotFound()->assertJsonPath('success', false);
        $this->get('/api/makanan?per_page=500')->assertUnprocessable()->assertJsonPath('success', false)->assertJsonStructure(['errors' => ['per_page']]);
        $this->post('/api/makanan')->assertStatus(405)->assertJsonPath('success', false);
    }
}
