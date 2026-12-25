{{-- Satu baris pesanan milik mahasiswa --}}
<li class="grid items-center gap-x-6 gap-y-3 py-5 first:pt-0 last:pb-0 sm:grid-cols-[1fr_auto_auto]">
    <div>
        <h3 class="text-xl font-bold"><a href="{{ route('pesanan.show', $pesanan) }}" class="hover:underline">{{ $pesanan->jumlah }} {{ $pesanan->makanan->nama_makanan }}</a></h3>
        <p>{{ $pesanan->makanan->toko->nama_toko }}, {{ $pesanan->nomor }}, {{ $pesanan->created_at->translatedFormat('j M Y, H.i') }}</p>
    </div>
    <p class="harga">@rupiah($pesanan->total_harga)</p>
    <p><x-status :status="$pesanan->status" /></p>
</li>
