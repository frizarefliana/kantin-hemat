@extends('layouts.app')

@section('title', 'Pesanan '.$pesanan->nomor)

@section('content')
<x-kelola :judul="'Pesanan '.$pesanan->nomor" :keterangan="'Dari '.$pesanan->user->name">
    @include('pesanan._rincian')
    @if ($pesanan->status->value === 'siap_diambil')
        <div class="mt-8"><h2 class="judul-kecil">QRIS untuk pembeli</h2><x-qris :pesanan="$pesanan" class="mt-4" /></div>
    @endif
    @if ($pesanan->status->aktif())
        <div class="mt-9 flex flex-wrap items-center gap-6 border-t border-navy/30 pt-7">@include('pesanan._aksi')</div>
    @endif
</x-kelola>
@endsection
