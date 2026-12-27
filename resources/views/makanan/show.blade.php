@extends('layouts.app')

@section('title', $makanan->nama_makanan)

@section('content')
<section class="pt-32">
    <div class="px-5 sm:px-16"><a href="{{ route('makanan.index') }}" class="tautan">&lt; Semua makanan</a></div>

    <div data-tone="light" class="panel mt-8 grid bg-white lg:grid-cols-[1.15fr_1fr]">
        <div class="p-5 sm:p-10">
            @if ($makanan->foto_url)
                <img src="{{ $makanan->foto_url }}" alt="{{ $makanan->nama_makanan }}" width="1200" height="900" class="potong aspect-4/3 w-full object-cover">
            @else
                <div class="potong flex aspect-4/3 items-center justify-center bg-pink">Belum ada foto</div>
            @endif

            <div class="mt-9 grid gap-8 sm:grid-cols-2">
                <div>
                    <h2 class="judul-kecil">Deskripsi</h2>
                    <p class="mt-3 whitespace-pre-line">{{ $makanan->deskripsi ?: 'Penjual belum menulis deskripsi.' }}</p>
                </div>
                <div>
                    <h2 class="judul-kecil">Ambil di</h2>
                    <p class="mt-3">
                        <a href="{{ route('toko.show', $makanan->toko) }}" class="tautan font-bold">{{ $makanan->toko->nama_toko }}</a><br>
                        {{ $makanan->toko->alamat }}<br>
                        Buka {{ $makanan->toko->jam_buka }}<br>
                        {{ $makanan->toko->kontak }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-pink p-6 sm:p-12">
            <p>{{ $makanan->kategori->nama_kategori }}</p>
            <h1 class="judul mt-3">{{ $makanan->nama_makanan }}</h1>

            <p class="mt-8 flex flex-wrap items-baseline gap-x-5">
                <span class="harga text-5xl">@rupiah($makanan->harga_diskon)</span>
                @if ($makanan->harga_asli > $makanan->harga_diskon)
                    <s class="text-xl"><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
                @endif
            </p>
            @if ($makanan->harga_asli > $makanan->harga_diskon)
                <p class="mt-2">Hemat @rupiah($makanan->harga_asli - $makanan->harga_diskon) per porsi</p>
            @endif

            <dl class="mt-8 grid grid-cols-2 border-y border-navy py-5">
                <div><dt class="text-base">Sisa stok</dt><dd @class(['text-2xl font-bold', 'stok-menipis' => $makanan->stok > 0 && $makanan->stok <= 3])>{{ $makanan->stok > 0 ? $makanan->stok : 'Habis' }}</dd></div>
                <div><dt class="text-base">Ambil sebelum</dt><dd class="text-2xl font-bold">{{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</dd></div>
            </dl>

            @includeIf('pesanan.form')
        </div>
    </div>
</section>
@endsection
