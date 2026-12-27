<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class DasborController extends Controller
{
    // Dashboard mahasiswa: profil dan ringkasan pesanan
    public function mahasiswa(Request $request)
    {
        $user = $request->user();

        return view('dasbor.mahasiswa', [
            'user' => $user,
            'aktif' => $user->pesanans()->aktif()->with(['makanan.toko' => fn ($toko) => $toko->withTrashed()])->latest('id')->get(),
            'selesai' => $user->pesanans()->where('status', StatusPesanan::Selesai)->count(),
        ]);
    }

    public function simpanProfil(Request $request)
    {
        $request->user()->update($request->validate(['name' => 'required|string|max:100']));

        return redirect()->route('akun')->with('ok', 'Profil disimpan.');
    }

    // Dashboard penjual: ringkasan toko, stok, dan pesanan
    public function penjual(Request $request)
    {
        $toko = $request->user()->toko;

        if (! $toko) {
            return redirect()->route('toko.saya')->with('error', 'Buat toko terlebih dahulu.');
        }

        $pesanan = fn () => Pesanan::untukToko($toko);

        return view('dasbor.penjual', [
            'toko' => $toko,
            'menunggu' => $pesanan()->where('status', StatusPesanan::Menunggu)->count(),
            'siap' => $pesanan()->where('status', StatusPesanan::SiapDiambil)->count(),
            'penjualan' => $pesanan()->where('status', StatusPesanan::Selesai)
                ->whereDate('dibayar_pada', today())
                ->toBase()
                ->selectRaw('metode_bayar, sum(total_harga) as total')
                ->groupBy('metode_bayar')
                ->pluck('total', 'metode_bayar'),
            'terbaru' => $pesanan()->aktif()->with(['makanan', 'user'])->oldest('id')->take(5)->get(),
            'menipis' => $toko->makanans()->where('stok', '<=', 3)->orderBy('stok')->get(),
        ]);
    }
}
