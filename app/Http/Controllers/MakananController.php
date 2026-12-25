<?php

namespace App\Http\Controllers;

use App\Models\Makanan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MakananController extends Controller
{
    // Katalog, pencarian, dan filter makanan
    public function index(Request $request)
    {
        $q = $this->kataKunci($request);
        $kategori_id = is_numeric($request->query('kategori_id')) ? (int) $request->query('kategori_id') : 0;

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $makanans = Makanan::with(['toko', 'kategori'])
            ->whereHas('toko')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subquery) use ($q) {
                    $subquery->where('nama_makanan', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%");
                });
            })
            ->when($kategori_id, function ($query) use ($kategori_id) {
                $query->where('kategori_id', $kategori_id);
            })
            // Makanan yang stoknya habis ditampilkan paling akhir.
            ->orderByRaw('stok > 0 desc')
            ->latest()
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('makanan.index', compact(
            'makanans', 'kategoris', 'q', 'kategori_id'
        ));
    }

    // Detail makanan
    public function show(Makanan $makanan)
    {
        $makanan->load(['toko', 'kategori']);

        abort_unless($makanan->toko, 404);

        return view('makanan.show', compact('makanan'));
    }

    // Daftar makanan milik penjual
    public function mine(Request $request)
    {
        $toko = $request->user()->toko;

        if (!$toko) {
            return redirect()->route('toko.saya')
                ->with('error', 'Buat toko terlebih dahulu.');
        }

        $makanans = $toko->makanans()
            ->with('kategori')
            ->latest()
            ->paginate(9);

        return view('makanan.mine', compact('toko', 'makanans'));
    }

    // Form tambah makanan
    public function create(Request $request)
    {
        $toko = $request->user()->toko;

        if (!$toko) {
            return redirect()->route('toko.saya')
                ->with('error', 'Buat toko terlebih dahulu.');
        }

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('makanan.form', [
            'makanan' => new Makanan(),
            'kategoris' => $kategoris,
        ]);
    }

    // Menyimpan makanan baru
    public function store(Request $request)
    {
        $toko = $request->user()->toko;

        if (!$toko) {
            return redirect()->route('toko.saya')
                ->with('error', 'Buat toko terlebih dahulu.');
        }

        $data = $this->validateData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('makanan', 'public');
        }

        $toko->makanans()->create($data);

        return redirect()->route('makanan.saya')
            ->with('ok', 'Makanan berhasil ditambahkan.');
    }

    // Form edit makanan
    public function edit(Request $request, Makanan $makanan)
    {
        $this->checkOwner($request, $makanan);

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('makanan.form', compact('makanan', 'kategoris'));
    }

    // Memperbarui makanan
    public function update(Request $request, Makanan $makanan)
    {
        $this->checkOwner($request, $makanan);

        $data = $this->validateData($request);

        unset($data['foto']);

        $fotoLama = $makanan->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('makanan', 'public');
        }

        $makanan->update($data);

        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('makanan.saya')
            ->with('ok', 'Makanan berhasil diperbarui.');
    }

    // Menghapus makanan
    public function destroy(Request $request, Makanan $makanan)
    {
        $this->checkOwner($request, $makanan);

        if ($makanan->pesanans()->aktif()->exists()) {
            return back()->with('error', 'Makanan ini masih punya pesanan yang belum selesai.');
        }

        $makanan->delete();

        return redirect()->route('makanan.saya')
            ->with('ok', 'Makanan berhasil dihapus.');
    }

    // Memastikan makanan milik toko pengguna
    private function checkOwner(Request $request, Makanan $makanan): void
    {
        $toko = $request->user()->toko;

        abort_unless(
            $toko && $toko->id == $makanan->toko_id,
            403
        );
    }

    // Validasi data makanan
    private function validateData(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_makanan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:2000',
            'harga_asli' => 'required|numeric|min:1|max:9999999999.99|decimal:0,2',
            'harga_diskon' => 'required|numeric|min:1|lte:harga_asli|decimal:0,2',
            'stok' => 'required|integer|min:0|max:2147483647',
            'batas_jam_ambil' => 'required|date_format:H:i',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
