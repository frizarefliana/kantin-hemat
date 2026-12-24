@extends('layouts.app')

@section('title', $toko->nama_toko)

@section('content')
<section class="px-5 pt-36 text-center sm:px-10">
    <h1 class="judul">{{ $toko->nama_toko }}</h1>
    <p class="mt-6">{{ $toko->alamat }}<br>Buka {{ $toko->jam_buka }}<br>{{ $toko->kontak }}</p>

    <h2 class="judul-kecil mt-20 text-pink">Makanan di toko ini</h2>
    <div class="mx-auto mt-12 grid max-w-7xl grid-cols-2 gap-x-5 gap-y-16 lg:grid-cols-4 lg:gap-x-8">
        @foreach ($makanans as $makanan)
            <x-kartu-makanan :makanan="$makanan" :toko="false" />
        @endforeach
    </div>
    @if ($makanans->isEmpty())
        <p>Toko ini belum memasang makanan.</p>
    @endif

    {{ $makanans->links() }}
</section>
@endsection
