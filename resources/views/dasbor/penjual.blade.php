@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
<x-kelola judul="Dasbor" :keterangan="$toko->nama_toko">
    <dl class="grid gap-y-7 sm:grid-cols-3">
        <div><dt>Pesanan menunggu</dt><dd class="judul mt-2">{{ $menunggu }}</dd></div>
        <div><dt>Siap diambil</dt><dd class="judul mt-2">{{ $siap }}</dd></div>
        <div><dt>Penjualan hari ini</dt><dd class="judul mt-2">@rupiah($penjualan->sum())</dd><dd class="mt-2">Tunai @rupiah($penjualan['tunai'] ?? 0), QRIS @rupiah($penjualan['qris'] ?? 0)</dd></div>
    </dl>

    <section class="mt-10 border-t border-navy/30 pt-8">
        <h2 class="judul-kecil">Perlu dikerjakan</h2>
        <x-galat nama="uang_diterima" /><x-galat nama="metode_bayar" />
        <ul class="mt-6 divide-y divide-navy/30">
            @forelse ($terbaru as $pesanan)
                @include('pesanan._baris-masuk')
            @empty
                <li>Semua pesanan sudah selesai.</li>
            @endforelse
        </ul>
    </section>

    <section class="mt-10 border-t border-navy/30 pt-8">
        <h2 class="judul-kecil">Stok menipis</h2>
        <ul class="mt-6 space-y-2">
            @forelse ($menipis as $makanan)
                <li><a href="{{ route('makanan.edit', $makanan) }}" class="tautan">{{ $makanan->nama_makanan }}</a>: {{ $makanan->stok > 0 ? 'sisa '.$makanan->stok : 'habis' }}</li>
            @empty
                <li>Semua makanan masih punya lebih dari 3 porsi.</li>
            @endforelse
        </ul>
    </section>
</x-kelola>
@endsection
