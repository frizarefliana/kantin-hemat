<?php

namespace Tests\Feature;

use App\Enums\StatusPesanan;
use App\Models\Kategori;
use App\Models\Makanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PesananTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    private User $penjual;

    private Makanan $makanan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo(now()->setTime(12, 0));

        $this->mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
        $this->penjual = $this->buatPenjual();
        $this->makanan = $this->penjual->toko->makanans()->create([
            'kategori_id' => Kategori::create(['nama_kategori' => 'Uji'])->id,
            'nama_makanan' => 'Bakso', 'harga_asli' => 15000, 'harga_diskon' => 9000, 'stok' => 5, 'batas_jam_ambil' => '20:00',
        ]);
    }

    private function buatPenjual(): User
    {
        $penjual = User::factory()->create(['role' => 'penjual']);
        $penjual->toko()->create(['nama_toko' => 'Warung', 'alamat' => 'Kios 1', 'kontak' => '08123456789', 'jam_buka' => '08.00-20.00']);

        return $penjual;
    }

    private function pesan(int|string $jumlah = 2, array $data = [])
    {
        return $this->actingAs($this->mahasiswa)
            ->post("/makanan/{$this->makanan->id}/pesan", $data + ['jumlah' => $jumlah, 'token' => (string) Str::uuid(), 'metode_bayar' => 'tunai']);
    }

    private function ubah(Pesanan $pesanan, string $status, ?User $oleh = null, array $bayar = [])
    {
        return $this->actingAs($oleh ?? $this->penjual)->patch("/pesanan-masuk/{$pesanan->id}", $bayar + ['status' => $status, 'metode_bayar' => 'tunai', 'uang_diterima' => 100000]);
    }

    private function stok(): int
    {
        return $this->makanan->fresh()->stok;
    }

    public function test_pesan_mengurangi_stok_dan_menghitung_total_di_server(): void
    {
        $this->pesan(2, ['total_harga' => 1, 'harga_satuan' => 1])->assertSessionHasNoErrors();

        $pesanan = Pesanan::sole();
        $this->assertSame(3, $this->stok());
        $this->assertEquals(18000, $pesanan->total_harga);
        $this->assertSame(StatusPesanan::Menunggu, $pesanan->status);
        $this->get("/pesanan/{$pesanan->id}")->assertOk()->assertSee('Rp18.000');
    }

    public function test_jumlah_tidak_valid_atau_melebihi_stok_ditolak(): void
    {
        foreach ([0, -1, 6, 'abc', '1.5', 101] as $jumlah) {
            $this->pesan($jumlah)->assertSessionHasErrors('jumlah');
        }

        $this->assertSame(5, $this->stok());
        $this->assertSame(0, Pesanan::count());
    }

    public function test_form_yang_terkirim_dua_kali_hanya_membuat_satu_pesanan(): void
    {
        $token = (string) Str::uuid();
        $this->pesan(2, ['token' => $token]);
        $this->pesan(2, ['token' => $token]);

        $this->assertSame(1, Pesanan::count());
        $this->assertSame(3, $this->stok());
    }

    public function test_pesanan_ditolak_setelah_batas_jam(): void
    {
        $this->travelTo(now()->setTime(20, 1));

        $this->pesan(1)->assertSessionHasErrors('jumlah');
        $this->assertSame(5, $this->stok());
    }

    public function test_pembatalan_mengembalikan_stok_tepat_satu_kali(): void
    {
        $this->pesan(2);
        $pesanan = Pesanan::sole();

        $this->patch("/pesanan/{$pesanan->id}/batal")->assertSessionHasNoErrors();
        $this->patch("/pesanan/{$pesanan->id}/batal")->assertSessionHasErrors('status');
        $this->ubah($pesanan, 'dibatalkan')->assertSessionHasErrors('status');

        $this->assertSame(5, $this->stok());
    }

    public function test_alur_status_sampai_selesai(): void
    {
        $this->pesan(1);
        $pesanan = Pesanan::sole();

        $this->ubah($pesanan, 'selesai')->assertSessionHasErrors('status');
        $this->ubah($pesanan, 'siap_diambil')->assertSessionHasNoErrors();
        $this->ubah($pesanan, 'menunggu')->assertSessionHasErrors('status');

        // Mahasiswa tidak bisa membatalkan makanan yang sudah disiapkan.
        $this->actingAs($this->mahasiswa)->patch("/pesanan/{$pesanan->id}/batal")->assertSessionHasErrors('status');

        $this->ubah($pesanan, 'selesai')->assertSessionHasNoErrors();
        $this->ubah($pesanan, 'dibatalkan')->assertSessionHasErrors('status');

        $this->assertSame(StatusPesanan::Selesai, $pesanan->fresh()->status);
        $this->assertNotNull($pesanan->fresh()->waktu_ambil);
        $this->assertSame(4, $this->stok());
    }

    public function test_harga_pesanan_lama_tidak_ikut_berubah(): void
    {
        $this->pesan(1);
        $this->makanan->update(['harga_diskon' => 12000]);

        $this->assertEquals(9000, Pesanan::sole()->total_harga);
    }

    public function test_hak_akses(): void
    {
        $this->pesan(1);
        $pesanan = Pesanan::sole();

        $lain = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($lain)->get("/pesanan/{$pesanan->id}")->assertForbidden();
        $this->actingAs($lain)->patch("/pesanan/{$pesanan->id}/batal")->assertForbidden();

        $penjualLain = $this->buatPenjual();
        $this->ubah($pesanan, 'siap_diambil', $penjualLain)->assertForbidden();
        $this->actingAs($penjualLain)->get("/pesanan-masuk/{$pesanan->id}")->assertForbidden();
        $this->actingAs($penjualLain)->get('/pesanan-masuk')->assertOk()->assertDontSee($pesanan->nomor);

        $this->actingAs($this->penjual)->post("/makanan/{$this->makanan->id}/pesan", ['jumlah' => 1, 'token' => (string) Str::uuid()])->assertForbidden();
        $this->actingAs($this->mahasiswa)->get('/pesanan-masuk')->assertForbidden();
        $this->assertSame(StatusPesanan::Menunggu, $pesanan->fresh()->status);
    }

    public function test_tamu_diarahkan_masuk_lalu_kembali_ke_form(): void
    {
        $url = "/makanan/{$this->makanan->id}/pesan";
        $this->get($url)->assertRedirect('/login');
        $this->post('/login', ['email' => $this->mahasiswa->email, 'password' => 'password'])->assertRedirect($url);
        $this->get($url)->assertRedirect("/makanan/{$this->makanan->id}#pesan");
    }

    public function test_makanan_dan_toko_dengan_pesanan_aktif_tidak_bisa_dihapus(): void
    {
        $this->pesan(1);
        $pesanan = Pesanan::sole();

        $this->actingAs($this->penjual)->delete("/makanan-saya/{$this->makanan->id}")->assertSessionHas('error');
        $this->delete('/toko-saya')->assertSessionHas('error');
        $this->assertNotSoftDeleted($this->makanan);

        // Setelah selesai boleh dihapus, dan riwayat mahasiswa tetap terbaca.
        $this->ubah($pesanan, 'siap_diambil');
        $this->ubah($pesanan, 'selesai');
        $this->delete("/makanan-saya/{$this->makanan->id}");
        $this->delete('/toko-saya');
        $this->assertSoftDeleted($this->makanan);
        $this->actingAs($this->mahasiswa)->get('/pesanan')->assertOk()->assertSee('Bakso');
        $this->get("/pesanan/{$pesanan->id}")->assertOk();
    }

    public function test_dashboard(): void
    {
        $this->pesan(4);

        $this->get('/akun')->assertOk()->assertSee('Bakso');
        $this->put('/akun', ['name' => 'Nama Baru', 'role' => 'penjual']);
        $this->assertSame(['Nama Baru', 'mahasiswa'], [$this->mahasiswa->fresh()->name, $this->mahasiswa->fresh()->role]);
        $this->actingAs($this->penjual)->get('/dasbor')->assertOk()->assertSee('Rp36.000')->assertSee('sisa 1');
        $this->get('/pesanan-masuk?status=menunggu')->assertOk()->assertSee('Bakso');
        $this->get('/pesanan-masuk?status[]=x')->assertOk();
    }
}
