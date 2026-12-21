@extends('layouts.app')
@section('title', $toko->nama_toko)
@section('content')
<h1 class="heading">{{ $toko->nama_toko }}</h1>
@if ($toko->foto)<img src="{{ asset('storage/'.$toko->foto) }}" alt="{{ $toko->nama_toko }}" class="my-6 w-full max-w-2xl rounded-2xl">@endif
<p>{{ $toko->alamat }}</p><p>Jam buka: {{ $toko->jam_buka }}</p><p>Kontak: {{ $toko->kontak }}</p>
@endsection
