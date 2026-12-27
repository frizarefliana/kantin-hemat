<?php

namespace Tests\Feature;

use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MitraTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function data(array $ubah = []): array
    {
        return $ubah + [
            'nama_toko' => 'Kios Baru', 'alamat' => 'Kios 12', 'kontak' => '08123456789', 'jam_buka' => '08.00-16.00',
            'name' => 'Penjual Baru', 'email' => 'baru@kantinhemat.test', 'password' => 'rahasia123', 'role' => 'admin',
        ];
    }

    public function test_admin_menambah_mitra_dan_penjualnya_bisa_masuk(): void
    {
        $this->post('/login', ['email' => 'admin@kantinhemat.test', 'password' => 'password123'])->assertRedirect('/mitra');
        $this->get('/mitra')->assertOk()->assertSee('Lauk Rumahan');
        $this->get('/mitra/create')->assertOk();
        $this->post('/mitra', $this->data())->assertRedirect('/mitra')->assertSessionHasNoErrors();
        $this->assertSame('penjual', User::where('email', 'baru@kantinhemat.test')->value('role'));

        $this->post('/logout');
        $this->get('/toko')->assertSee('Kios Baru');
        $this->post('/login', ['email' => 'baru@kantinhemat.test', 'password' => 'rahasia123'])->assertRedirect('/dasbor');
        $this->get('/dasbor')->assertOk()->assertSee('Kios Baru');
    }

    public function test_ubah_nonaktifkan_dan_aktifkan(): void
    {
        $toko = Toko::where('nama_toko', 'Kuah Hangat')->first();
        $this->actingAs(User::where('role', 'admin')->first());

        $this->get("/mitra/{$toko->id}/edit")->assertOk();
        $this->put("/mitra/{$toko->id}", $this->data(['nama_toko' => 'Lauk Rumahan']))->assertSessionHasErrors('nama_toko');
        $this->put("/mitra/{$toko->id}", $this->data(['nama_toko' => 'Kuah Panas']))->assertSessionHasNoErrors();
        $this->delete("/mitra/{$toko->id}");
        $this->assertSoftDeleted($toko);
        $this->get('/mitra')->assertOk()->assertSee('nonaktif');
        $this->patch("/mitra/{$toko->id}/pulihkan");
        $this->assertNotSoftDeleted($toko);
        $this->assertSame('Kuah Panas', $toko->fresh()->nama_toko);
    }

    public function test_selain_admin_ditolak(): void
    {
        $this->get('/mitra')->assertRedirect('/login');
        foreach (['penjual', 'mahasiswa'] as $peran) {
            $this->actingAs(User::where('role', $peran)->first())->get('/mitra')->assertForbidden();
            $this->post('/mitra', $this->data())->assertForbidden();
        }
    }
}
