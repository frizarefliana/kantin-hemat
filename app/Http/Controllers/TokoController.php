<?php
namespace App\Http\Controllers;
use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class TokoController extends Controller {
    public function index(Request $request) {
        $q = $request->string('q')->trim()->toString();
        $tokos = Toko::when($q, fn ($query) => $query->where('nama_toko', 'like', "%{$q}%"))
            ->latest()->paginate(9)->withQueryString();
        return view('toko.index', compact('tokos', 'q'));
    }
    public function show(Toko $toko) { return view('toko.show', compact('toko')); }
    public function mine(Request $request) {
        return view('toko.form', ['toko' => $request->user()->toko]);
    }
    // Selalu memakai toko milik user yang login, jadi toko orang lain tidak bisa diubah.
    public function save(Request $request) {
        $data = $request->validate([
            'nama_toko' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'kontak' => ['required', 'regex:/^[0-9+ -]{8,20}$/'],
            'jam_buka' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $toko = $request->user()->toko()->withTrashed()->firstOrNew();
        if ($request->hasFile('foto')) {
            if ($toko->foto) Storage::disk('public')->delete($toko->foto);
            $data['foto'] = $request->file('foto')->store('toko', 'public');
        }
        $toko->fill($data);
        $toko->deleted_at = null;
        $toko->save();
        return redirect()->route('toko.saya')->with('ok', 'Profil toko disimpan.');
    }
    public function destroy(Request $request) {
        $request->user()->toko()->firstOrFail()->delete();
        return redirect()->route('toko.saya')->with('ok', 'Toko dihapus.');
    }
}
