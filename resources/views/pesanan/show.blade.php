@extends('layouts.app')

@section('title', 'Pesanan '.$pesanan->nomor)

@section('content')
<x-kelola :judul="'Pesanan '.$pesanan->nomor">
    <x-slot:aksi><a href="{{ route('pesanan.index') }}" class="tautan">Semua pesanan</a></x-slot:aksi>

    @if ($pesanan->status->value === 'siap_diambil')
        <p class="mb-8 bg-pink p-5 text-xl font-bold">Makananmu sudah siap. Tunjukkan nomor {{ $pesanan->nomor }} di kios.</p>
    @endif

    @include('pesanan._rincian')

    @if ($pesanan->status->value === 'siap_diambil' && $pesanan->metode_bayar->value === 'qris')
        <div class="mt-8 border-t border-navy/30 pt-6">
            <h2 class="judul-kecil">Bayar dengan QRIS</h2>
            <p class="mt-3">Pindai di kios dan tunjukkan bukti bayarnya. Penjual yang menandai pesanan selesai.</p>
            <x-qris :pesanan="$pesanan" class="mt-5" />
        </div>
    @endif

    <div class="mt-8 border-t border-navy/30 pt-6">
        <h2 class="judul-kecil">Ambil di</h2>
        <p class="mt-3"><strong>{{ $pesanan->makanan->toko->nama_toko }}</strong><br>{{ $pesanan->makanan->toko->alamat }}<br>{{ $pesanan->makanan->toko->kontak }}</p>
    </div>

    @if ($pesanan->status->tujuan('mahasiswa'))
        <div class="mt-8">
            <x-konfirmasi id="batal" :action="route('pesanan.batal', $pesanan)" method="PATCH" tombol="Batalkan pesanan" ya="Ya, batalkan" judul="Batalkan pesanan ini?">
                <p>Stok akan dikembalikan dan pesanan tidak bisa diaktifkan lagi.</p>
            </x-konfirmasi>
        </div>
    @endif
</x-kelola>
@endsection
