<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class TokoTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->withoutVite(); }
    public function test_register_login_logout(): void {
        $this->post('/register', ['name' => 'A', 'email' => 'a@x.id', 'role' => 'penjual', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])->assertRedirect('/toko-saya');
        $this->post('/logout'); $this->assertGuest();
        $this->post('/login', ['email' => 'a@x.id', 'password' => 'rahasia123'])->assertRedirect('/toko-saya');
        $this->assertAuthenticated();
    }
    public function test_crud_toko(): void {
        $u = User::factory()->create(['role' => 'penjual']);
        $data = ['nama_toko' => 'Warung Uji', 'alamat' => 'Jl. Uji', 'kontak' => '08123456789', 'jam_buka' => '08.00-20.00'];
        $this->actingAs($u)->get('/toko-saya')->assertOk();
        $this->post('/toko-saya', $data)->assertSessionHasNoErrors();
        $this->get('/toko')->assertSee('Warung Uji');
        $this->get('/toko/1')->assertOk();
        $this->post('/toko-saya', ['nama_toko' => 'Baru'] + $data);
        $this->assertDatabaseHas('tokos', ['nama_toko' => 'Baru']);
        $this->delete('/toko-saya'); $this->assertSoftDeleted('tokos');
        $this->post('/toko-saya', $data); $this->assertDatabaseCount('tokos', 1);
    }
    public function test_mahasiswa_ditolak_dan_admin_tidak_bisa_didaftarkan(): void {
        $this->actingAs(User::factory()->create(['role' => 'mahasiswa']))->get('/toko-saya')->assertForbidden();
        auth()->logout();
        $this->post('/register', ['role' => 'admin'])->assertSessionHasErrors('role');
    }
}
