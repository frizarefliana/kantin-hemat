@extends('layouts.app')
@section('title', $toko->nama_toko)
@section('content')
<h1 class="heading">{{ $toko->nama_toko }}</h1>
@if ($toko->foto)<img src="{{ $toko->foto_url }}" alt="{{ $toko->nama_toko }}" class="my-6 w-full max-w-2xl rounded-2xl">@endif
<p>{{ $toko->alamat }}</p><p>Jam buka: {{ $toko->jam_buka }}</p><p>Kontak: {{ $toko->kontak }}</p>
<h2 class="mt-10 text-2xl font-semibold">Makanan di toko ini</h2>
<ul class="mt-4 space-y-2">
@forelse ($makanans as $makanan)
<li><a class="underline" href="{{ route('makanan.show', $makanan) }}">{{ $makanan->nama_makanan }}</a> Rp{{ number_format($makanan->harga_diskon, 0, ',', '.') }}</li>
@empty
<li>Belum ada makanan.</li>
@endforelse
</ul>
<div class="mt-8">{{ $makanans->links() }}</div>
@endsection
