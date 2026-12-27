<dl class="grid gap-x-10 gap-y-6 sm:grid-cols-2">
    <div><dt class="text-base">Makanan</dt><dd class="text-xl font-bold">{{ $pesanan->makanan->nama_makanan }}</dd></div>
    <div><dt class="text-base">Status</dt><dd class="mt-1"><x-status :status="$pesanan->status" /></dd></div>
    <div><dt class="text-base">Jumlah</dt><dd class="text-xl">{{ $pesanan->jumlah }} porsi, masing-masing @rupiah($pesanan->harga_satuan)</dd></div>
    <div><dt class="text-base">{{ $pesanan->dibayar_pada ? 'Total, sudah dibayar' : 'Total, bayar di kios' }}</dt><dd class="harga mt-1 text-4xl">@rupiah($pesanan->total_harga)</dd></div>
    <div>
        <dt class="text-base">Pembayaran</dt>
        <dd class="text-xl">{{ $pesanan->metode_bayar->label() }}@if ($pesanan->dibayar_pada), diterima {{ $pesanan->dibayar_pada->format('H.i') }}@endif</dd>
        @if ($pesanan->uang_diterima)<dd>Uang @rupiah($pesanan->uang_diterima), kembali @rupiah($pesanan->kembalian)</dd>@endif
    </div>
    <div><dt class="text-base">Dipesan</dt><dd>{{ $pesanan->created_at->translatedFormat('l, j F Y, H.i') }}</dd></div>
    <div>
        @if ($pesanan->waktu_ambil)
            <dt class="text-base">Diambil</dt><dd>{{ $pesanan->waktu_ambil->translatedFormat('l, j F Y, H.i') }}</dd>
        @else
            <dt class="text-base">Batas pengambilan</dt><dd>{{ str_replace(':', '.', substr($pesanan->makanan->batas_jam_ambil, 0, 5)) }}</dd>
        @endif
    </div>
</dl>
<x-galat nama="status" /><x-galat nama="uang_diterima" /><x-galat nama="metode_bayar" />
