<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        $q = $this->kataKunci($request);

        $tokos = Toko::withCount('makanans')
            ->when($q !== '', fn ($query) => $query->where('nama_toko', 'like', "%{$q}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('toko.index', compact('tokos', 'q'));
    }

    public function show(Toko $toko)
    {
        $makanans = $toko->makanans()
            ->with(['kategori', 'toko'])
            ->latest()
            ->paginate(12);

        return view('toko.show', compact('toko', 'makanans'));
    }

    public function mine(Request $request)
    {
        return view('toko.form', ['toko' => $request->user()->toko]);
    }

    // Selalu memakai toko milik user yang login, jadi toko orang lain tidak bisa diubah.
    public function save(Request $request)
    {
        $data = $request->validate([
            'nama_toko' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'kontak' => ['required', 'regex:/^[0-9+ -]{8,20}$/'],
            'jam_buka' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'qris' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['foto'], $data['qris']);

        $toko = $request->user()->toko()->withTrashed()->firstOrNew();
        $fotoLama = $toko->foto;
        $qrisLama = $toko->qris;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('toko', 'public');
        }

        if ($request->hasFile('qris')) {
            $data['qris'] = $request->file('qris')->store('qris', 'public');
        }

        $toko->fill($data);
        $toko->deleted_at = null;
        $toko->save();

        // Foto lama baru dihapus setelah data tersimpan.
        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        if (isset($data['qris']) && $qrisLama) {
            Storage::disk('public')->delete($qrisLama);
        }

        return redirect()->route('toko.saya')->with('ok', 'Profil toko disimpan.');
    }

    public function destroy(Request $request)
    {
        $toko = $request->user()->toko()->firstOrFail();

        if (Pesanan::untukToko($toko)->aktif()->exists()) {
            return back()->with('error', 'Toko masih punya pesanan yang belum selesai.');
        }

        $toko->delete();

        return redirect()->route('toko.saya')->with('ok', 'Toko dihapus.');
    }
}
