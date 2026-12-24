@extends('layouts.app')

@section('title', 'Katalog makanan')

@section('content')
<section class="px-5 pt-36 sm:px-10">
    <div class="mx-auto max-w-xl text-center">
        <h1 class="judul">Makanan hari ini</h1>
        <p class="mt-6">Makanan layak konsumsi yang belum terjual hari ini, dengan harga diskon. Pesan di sini, lalu ambil di tempat.</p>
    </div>

    <form method="get" action="{{ route('makanan.index') }}" class="mx-auto mt-12 grid max-w-4xl items-end gap-6 sm:grid-cols-[1fr_14rem_auto]">
        <label class="block">Cari makanan
            <input class="field" type="search" name="q" value="{{ $q }}" maxlength="100">
        </label>
        <label class="block">Kategori
            <select class="field" name="kategori_id">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected($kategori_id == $kategori->id)>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn-garis">Cari</button>
    </form>

    <p class="mt-14 text-center">
        {{ $makanans->total() }} makanan
        @if ($q !== '' || $kategori_id)
            ditemukan. <a href="{{ route('makanan.index') }}" class="tautan">Tampilkan semua</a>
        @endif
    </p>

    @if ($makanans->isNotEmpty())
        <div class="mx-auto mt-10 grid max-w-7xl grid-cols-2 gap-x-5 gap-y-16 lg:grid-cols-4 lg:gap-x-8">
            @foreach ($makanans as $makanan)
                <x-kartu-makanan :makanan="$makanan" />
            @endforeach
        </div>
    @else
        <p class="mt-4 text-center">Coba kata lain atau pilih kategori yang berbeda.</p>
    @endif

    {{ $makanans->links() }}
</section>
@endsection
