@extends('layouts.app')

@section('title', $makanan->nama_makanan)

@section('content')

<a href="{{ route('makanan.index') }}" class="underline">
    &larr; Kembali ke katalog makanan
</a>

<div class="mt-6 grid gap-8 md:grid-cols-2">

    <div>

        @if ($makanan->foto)

            <img
                src="{{ asset('storage/'.$makanan->foto) }}"
                alt="{{ $makanan->nama_makanan }}"
                class="aspect-4/3 w-full object-cover rounded-2xl"
            >

        @else

            <div class="aspect-4/3 rounded-2xl bg-gray-100 flex items-center justify-center">
                <p class="text-gray-500">Belum ada foto</p>
            </div>

        @endif

    </div>

    <div class="space-y-4">

        <p class="text-sm text-gray-500">
            {{ $makanan->kategori->nama_kategori }}
        </p>

        <h1 class="heading">
            {{ $makanan->nama_makanan }}
        </h1>

        <p>
            Dijual oleh:

            <a
                href="{{ route('toko.show', $makanan->toko) }}"
                class="underline text-tomato"
            >
                {{ $makanan->toko->nama_toko }}
            </a>
        </p>

        <div>
            <p class="line-through text-gray-500">
                Rp{{ number_format($makanan->harga_asli, 0, ',', '.') }}
            </p>

            <p class="text-3xl font-semibold text-tomato">
                Rp{{ number_format($makanan->harga_diskon, 0, ',', '.') }}
            </p>
        </div>

        <div>
            <h2 class="font-semibold">Deskripsi makanan</h2>

            <p class="mt-2 whitespace-pre-line">{{ $makanan->deskripsi ?: 'Belum ada deskripsi.' }}</p>
        </div>

        <div>
            <h2 class="font-semibold">Informasi ketersediaan</h2>

            <p class="mt-2">
                Stok tersedia: {{ $makanan->stok }}
            </p>

            <p>
                Batas jam pengambilan:
                {{ substr($makanan->batas_jam_ambil, 0, 5) }}
            </p>

            @if ($makanan->stok == 0)
                <p class="mt-2 text-burgundy font-semibold">
                    Stok habis
                </p>
            @endif
        </div>

        <div>
            <h2 class="font-semibold">Lokasi pengambilan</h2>

            <p class="mt-2">{{ $makanan->toko->alamat }}</p>

            <p>Jam buka: {{ $makanan->toko->jam_buka }}</p>

            <p>Kontak: {{ $makanan->toko->kontak }}</p>
        </div>

        <a
            href="{{ route('toko.show', $makanan->toko) }}"
            class="btn inline-block"
        >
            Lihat toko
        </a>

    </div>

</div>

@endsection