{{-- QRIS toko. Tanpa gambar resmi, yang tampil adalah QR contoh yang tidak bisa dibayar. --}}
@props(['pesanan'])
@php($toko = $pesanan->makanan->toko)

<div {{ $attributes->class('w-full max-w-xs border border-navy bg-white p-5 text-center') }}>
    <p class="text-xl font-bold">{{ $toko->nama_toko }}</p>
    @if ($toko->qris)
        <img src="{{ asset('storage/'.$toko->qris) }}" alt="QRIS {{ $toko->nama_toko }}" class="mx-auto mt-3 w-full">
    @elseif (! app()->isProduction())
        <div class="mx-auto mt-3 aspect-square w-full" data-qr="CONTOH KANTINHEMAT, BUKAN QRIS. {{ $pesanan->nomor }}, Rp{{ (int) $pesanan->total_harga }}" role="img" aria-label="QR contoh"></div>
        <p class="mt-3 bg-rose p-2 text-base font-bold">QR contoh, bukan QRIS asli. Tidak bisa dipakai membayar.</p>
    @else
        <p class="mt-3">Toko belum memasang QRIS. Minta kodenya di kios.</p>
    @endif
    <p class="harga mt-4 text-3xl">@rupiah($pesanan->total_harga)</p>
    <p class="text-base">{{ $pesanan->nomor }}</p>
</div>
