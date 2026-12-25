<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Makanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Kategori dipakai bersama oleh semua toko.
 * Karena itu penjual hanya boleh mengubah kategori yang tidak dipakai toko lain,
 * dan hanya boleh menghapus kategori yang tidak dipakai sama sekali.
 */
class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $toko_id = $request->user()->toko?->id;

        $kategoris = Kategori::withCount([
            'makanans as total' => fn ($query) => $query->withTrashed(),
            'makanans as milik_lain' => fn ($query) => $query->withTrashed()->where('toko_id', '!=', $toko_id ?? 0),
        ])->orderBy('nama_kategori')->get();

        return view('kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        Kategori::create($this->validasi($request));

        return redirect()->route('kategori.index')->with('ok', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        if ($this->dipakaiTokoLain($request, $kategori)) {
            return back()->with('error', 'Kategori ini juga dipakai toko lain, jadi namanya tidak bisa diubah.');
        }

        $kategori->update($this->validasi($request, $kategori));

        return redirect()->route('kategori.index')->with('ok', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Makanan yang sudah dihapus tetap dihitung karena masih tersimpan di database.
        if (Makanan::withTrashed()->where('kategori_id', $kategori->id)->exists()) {
            return back()->with('error', 'Kategori masih dipakai makanan, jadi tidak bisa dihapus.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('ok', 'Kategori dihapus.');
    }

    private function validasi(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategoris')->ignore($kategori)],
        ]);
    }

    private function dipakaiTokoLain(Request $request, Kategori $kategori): bool
    {
        return Makanan::withTrashed()
            ->where('kategori_id', $kategori->id)
            ->where('toko_id', '!=', $request->user()->toko?->id ?? 0)
            ->exists();
    }
}
