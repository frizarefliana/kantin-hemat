@extends('layouts.app')

@section('title', 'Pesanan '.$pesanan->nomor)

@section('content')
<x-kelola :judul="'Pesanan '.$pesanan->nomor" :keterangan="'Dari '.$pesanan->user->name">
    @include('pesanan._rincian')
    @if ($pesanan->status->aktif())
        <div class="mt-9 flex flex-wrap items-center gap-6 border-t border-navy/30 pt-7">@include('pesanan._aksi')</div>
    @endif
</x-kelola>
@endsection
