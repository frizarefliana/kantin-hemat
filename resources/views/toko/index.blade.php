@extends('layouts.app')

@section('title', 'Toko')

@section('content')
<section class="px-5 pt-36 sm:px-10">
    <div class="mx-auto max-w-xl text-center">
        <h1 class="judul">Toko di kantin</h1>
        <form method="get" action="{{ route('toko.index') }}" class="mt-10 flex items-end gap-5 text-left">
            <label class="block grow">Cari nama toko
                <input class="field" type="search" name="q" value="{{ $q }}" maxlength="100">
            </label>
            <button class="btn-garis">Cari</button>
        </form>
    </div>

    <div class="mx-auto mt-16 grid max-w-7xl gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($tokos as $toko)
            <a href="{{ route('toko.show', $toko) }}" class="group block text-center">
                <div class="potong aspect-4/3 overflow-hidden bg-rose">
                    @if ($toko->foto_url)
                        <img src="{{ $toko->foto_url }}" alt="" width="1200" height="900" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    @else
                        <span class="flex h-full items-center justify-center text-navy">Belum ada foto</span>
                    @endif
                </div>
                <h2 class="judul-kecil mt-6 text-pink">{{ $toko->nama_toko }}</h2>
                <p class="mt-2">{{ $toko->alamat }}</p>
                <p>{{ $toko->makanans_count }} makanan</p>
            </a>
        @empty
            <p class="text-center sm:col-span-2 lg:col-span-3">Belum ada toko yang cocok.</p>
        @endforelse
    </div>

    {{ $tokos->links() }}
</section>
@endsection
