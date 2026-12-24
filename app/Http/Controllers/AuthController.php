<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
    public function register(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'role' => 'required|in:mahasiswa,penjual',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        Auth::login(User::create($data));
        $request->session()->regenerate();
        return $this->home('Akun berhasil dibuat.');
    }
    public function login(Request $request) {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($data, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return $this->home('Berhasil masuk.');
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('ok', 'Kamu sudah keluar.');
    }
    private function home(string $message) {
        $user = Auth::user();
        if ($user->role === 'penjual') {
            return redirect()->route($user->toko ? 'dasbor' : 'toko.saya')->with('ok', $message);
        }
        if ($user->role === 'admin') {
            return redirect()->route('mitra.index')->with('ok', $message);
        }
        // Mahasiswa kembali ke halaman yang tadi ingin dibuka, misalnya form pesanan.
        return redirect()->intended(route('makanan.index'))->with('ok', $message);
    }
}
