@extends('layouts.app')
@section('title', 'Toko')
@section('content')
<h1 class="heading">Toko mitra</h1>
<form class="my-6 flex gap-2 max-w-md"><input class="field" name="q" value="{{ $q }}" placeholder="Cari nama toko" aria-label="Cari nama toko"><button class="btn">Cari</button></form>
<div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
@forelse ($tokos as $toko)
<a href="{{ route('toko.show', $toko) }}" class="group">
@if ($toko->foto)<img src="{{ asset('storage/'.$toko->foto) }}" alt="{{ $toko->nama_toko }}" class="aspect-4/3 w-full object-cover rounded-2xl">@endif
<h2 class="mt-3 text-xl font-semibold group-hover:text-tomato">{{ $toko->nama_toko }}</h2>
<p>{{ $toko->alamat }}</p>
</a>
@empty
<p>Belum ada toko yang cocok.</p>
@endforelse
</div>
<div class="mt-8">{{ $tokos->links() }}</div>
@endsection
