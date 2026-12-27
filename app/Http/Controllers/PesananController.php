<?php

namespace App\Http\Controllers;

use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Models\Makanan;
use App\Models\Pesanan;
use App\Services\LayananPesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Pesanan dari sisi mahasiswa
class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanans = $request->user()->pesanans()
            ->with(['makanan.toko' => fn ($toko) => $toko->withTrashed()])
            ->latest('id')
            ->paginate(10);

        return view('pesanan.index', compact('pesanans'));
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id === $request->user()->id, 403);

        $pesanan->load(['makanan.toko' => fn ($toko) => $toko->withTrashed()]);

        return view('pesanan.show', compact('pesanan'));
    }

    // Tujuan tautan "Masuk untuk memesan": setelah login, kembali ke form pesanan.
    public function mulai(Makanan $makanan)
    {
        return redirect()->to(route('makanan.show', $makanan).'#pesan');
    }

    public function store(Request $request, Makanan $makanan, LayananPesanan $layanan)
    {
        // Harga dan total dari browser sengaja tidak dibaca.
        $data = $request->validate([
            'jumlah' => 'required|integer|min:1|max:100',
            'token' => 'required|uuid',
            'metode_bayar' => ['required', Rule::enum(MetodeBayar::class)],
        ]);

        $pesanan = $layanan->buat($request->user(), $makanan->id, (int) $data['jumlah'], $data['token'], MetodeBayar::from($data['metode_bayar']));

        return redirect()->route('pesanan.show', $pesanan)->with('ok', 'Pesanan terkirim ke penjual.');
    }

    public function batal(Request $request, Pesanan $pesanan, LayananPesanan $layanan)
    {
        abort_unless($pesanan->user_id === $request->user()->id, 403);

        $layanan->ubahStatus($pesanan, StatusPesanan::Dibatalkan, 'mahasiswa');

        return redirect()->route('pesanan.show', $pesanan)->with('ok', 'Pesanan dibatalkan.');
    }
}
