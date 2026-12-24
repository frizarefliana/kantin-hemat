<?php

namespace Tests\Feature;

use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Models\Makanan;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\LayananPesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    private User $penjual;

    private Pesanan $pesanan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo(now()->setTime(12, 0));
        $this->seed();

        $this->mahasiswa = User::where('email', 'mahasiswa@kantinhemat.test')->first();
        $this->penjual = User::where('email', 'penjual2@kantinhemat.test')->first();
        $soto = Makanan::where('nama_makanan', 'Soto Ayam')->first(); // Rp11.000
        $layanan = app(LayananPesanan::class);
        $this->pesanan = $layanan->buat($this->mahasiswa, $soto->id, 2, (string) Str::uuid(), MetodeBayar::Qris);
        $layanan->ubahStatus($this->pesanan, StatusPesanan::SiapDiambil, 'penjual');
    }

    private function selesaikan(array $data)
    {
        return $this->actingAs($this->penjual)->patch("/pesanan-masuk/{$this->pesanan->id}", ['status' => 'selesai'] + $data);
    }

    public function test_pesanan_tidak_bisa_selesai_tanpa_pembayaran(): void
    {
        $this->selesaikan([])->assertSessionHasErrors('metode_bayar');
        $this->selesaikan(['metode_bayar' => 'transfer'])->assertSessionHasErrors('metode_bayar');
        $this->selesaikan(['metode_bayar' => 'tunai'])->assertSessionHasErrors('uang_diterima');
        $this->selesaikan(['metode_bayar' => 'tunai', 'uang_diterima' => 21999])->assertSessionHasErrors('uang_diterima');

        $this->assertSame(StatusPesanan::SiapDiambil, $this->pesanan->fresh()->status);
    }

    public function test_tunai_dicatat_dengan_kembalian_dan_boleh_berbeda_dari_pilihan_awal(): void
    {
        $this->selesaikan(['metode_bayar' => 'tunai', 'uang_diterima' => 50000])->assertSessionHasNoErrors();

        $pesanan = $this->pesanan->fresh();
        $this->assertSame([MetodeBayar::Tunai, 28000.0], [$pesanan->metode_bayar, $pesanan->kembalian]);
        $this->assertNotNull($pesanan->dibayar_pada);
        $this->actingAs($this->mahasiswa)->get("/pesanan/{$pesanan->id}")->assertSee('kembali Rp28.000');
    }

    public function test_qris_dicatat_dan_masuk_penjualan_hari_ini(): void
    {
        $this->selesaikan(['metode_bayar' => 'qris'])->assertSessionHasNoErrors();

        $this->assertNull($this->pesanan->fresh()->uang_diterima);
        $this->get('/dasbor')->assertSee('Tunai Rp0, QRIS Rp22.000');
    }

    public function test_qr_contoh_diganti_qris_toko_setelah_diunggah(): void
    {
        Storage::fake('public');
        $this->actingAs($this->mahasiswa)->get("/pesanan/{$this->pesanan->id}")->assertSee('bukan QRIS asli');

        $toko = $this->penjual->toko;
        $this->actingAs($this->penjual)->post('/toko-saya', $toko->only('nama_toko', 'alamat', 'kontak', 'jam_buka') + ['qris' => UploadedFile::fake()->image('q.png')])->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($toko->fresh()->qris);

        $this->actingAs($this->mahasiswa)->get("/pesanan/{$this->pesanan->id}")->assertDontSee('bukan QRIS asli')->assertSee($toko->fresh()->qris);
    }

    public function test_pesanan_yang_dibatalkan_tetap_ada_di_riwayat(): void
    {
        $this->actingAs($this->penjual)->patch("/pesanan-masuk/{$this->pesanan->id}", ['status' => 'dibatalkan'])->assertSessionHasNoErrors();

        $this->get('/pesanan-masuk?status=dibatalkan')->assertSee($this->pesanan->nomor);
        $this->actingAs($this->mahasiswa)->get('/pesanan')->assertSee($this->pesanan->nomor)->assertSee('Dibatalkan');
    }
}
