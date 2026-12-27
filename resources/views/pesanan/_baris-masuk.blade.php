<li class="grid items-center gap-x-8 gap-y-4 py-5 first:pt-0 last:pb-0 md:grid-cols-[1fr_auto_auto]">
    <div>
        <h3 class="text-xl font-bold"><a href="{{ route('pesanan-masuk.show', $pesanan) }}" class="hover:underline">{{ $pesanan->jumlah }} {{ $pesanan->makanan->nama_makanan }}</a></h3>
        <p>{{ $pesanan->user->name }}, {{ $pesanan->nomor }}, {{ $pesanan->created_at->translatedFormat('j M, H.i') }}</p>
    </div>
    <p class="flex items-center gap-5"><span class="harga">@rupiah($pesanan->total_harga)</span> <x-status :status="$pesanan->status" /></p>
    <div class="flex items-center gap-5 md:min-w-64 md:justify-end">@include('pesanan._aksi')</div>
</li>
