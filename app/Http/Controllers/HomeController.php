<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Makanan;

class HomeController extends Controller
{
    public function index()
    {
        $tersedia = fn () => Makanan::with(['toko', 'kategori'])->whereHas('toko')->where('stok', '>', 0);

        // Unggulan: potongan harga terbesar yang stoknya masih ada.
        $unggulan = $tersedia()
            ->orderByRaw('(harga_asli - harga_diskon) desc')
            ->orderBy('id')
            ->take(4)
            ->get();

        $pilihan = $tersedia()
            ->whereNotIn('id', $unggulan->modelKeys())
            ->latest()
            ->latest('id')
            ->take(8)
            ->get();

        $kategoris = Kategori::withCount(['makanans' => fn ($query) => $query->whereHas('toko')])
            ->orderByDesc('makanans_count')
            ->get()
            ->where('makanans_count', '>', 0);

        return view('home', compact('unggulan', 'pilihan', 'kategoris'));
    }
}
