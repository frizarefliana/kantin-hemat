<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use App\Services\LayananPesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Pesanan dari sisi penjual
class PesananMasukController extends Controller
{
    public function index(Request $request)
    {
        $toko = $request->user()->toko;

        if (! $toko) {
            return redirect()->route('toko.saya')->with('error', 'Buat toko terlebih dahulu.');
        }

        $status = StatusPesanan::tryFrom(is_string($request->query('status')) ? $request->query('status') : '');

        $pesanans = Pesanan::untukToko($toko)
            ->with(['makanan', 'user'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $jumlah = Pesanan::untukToko($toko)
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('pesanan.masuk', compact('toko', 'pesanans', 'status', 'jumlah'));
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        $this->cekPemilik($request, $pesanan);
        $pesanan->load(['makanan', 'user']);

        return view('pesanan.masuk-show', compact('pesanan'));
    }

    public function update(Request $request, Pesanan $pesanan, LayananPesanan $layanan)
    {
        $this->cekPemilik($request, $pesanan);

        $data = $request->validate(['status' => ['required', Rule::enum(StatusPesanan::class)]]);
        $pesanan = $layanan->ubahStatus($pesanan, StatusPesanan::from($data['status']), 'penjual');

        return back()->with('ok', "Pesanan {$pesanan->nomor}: {$pesanan->status->label()}.");
    }

    private function cekPemilik(Request $request, Pesanan $pesanan): void
    {
        $toko = $request->user()->toko;

        abort_unless($toko && $pesanan->makanan->toko_id === $toko->id, 403);
    }
}
