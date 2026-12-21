@extends('layouts.app')

@section('title', 'Katalog makanan')

@section('content')

<h1 class="heading">Katalog makanan</h1>

<p class="mt-2">
    Temukan makanan dengan harga hemat dari toko mitra KantinHemat.
</p>

<form
    method="get"
    action="{{ route('makanan.index') }}"
    class="my-6 flex flex-wrap items-center gap-3"
>
    <input
        class="field"
        type="search"
        name="q"
        value="{{ $q }}"
        placeholder="Cari nama makanan"
        aria-label="Cari makanan"
    >

    <select
        class="field"
        name="kategori_id"
        aria-label="Filter kategori"
    >
        <option value="">Semua kategori</option>

        @foreach ($kategoris as $kategori)
            <option
                value="{{ $kategori->id }}"
                @selected($kategori_id == $kategori->id)
            >
                {{ $kategori->nama_kategori }}
            </option>
        @endforeach

    </select>

    <button type="submit" class="btn">
        Cari
    </button>

    <a href="{{ route('makanan.index') }}" class="underline">
        Reset
    </a>

</form>

<div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

    @forelse ($makanans as $makanan)

        <a
            href="{{ route('makanan.show', $makanan) }}"
            class="group"
        >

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

            <h2 class="mt-3 text-xl font-semibold group-hover:text-tomato">
                {{ $makanan->nama_makanan }}
            </h2>

            <p class="text-sm">
                {{ $makanan->toko->nama_toko }}
            </p>

            <p class="text-sm text-gray-500">
                {{ $makanan->kategori->nama_kategori }}
            </p>

            <p class="mt-2 line-through text-gray-500">
                Rp{{ number_format($makanan->harga_asli, 0, ',', '.') }}
            </p>

            <p class="text-xl font-semibold text-tomato">
                Rp{{ number_format($makanan->harga_diskon, 0, ',', '.') }}
            </p>

            @if ($makanan->stok > 0)

                <p class="mt-2">
                    Stok: {{ $makanan->stok }}
                </p>

            @else

                <p class="mt-2 text-burgundy font-semibold">
                    Stok habis
                </p>

            @endif

            <p>
                Batas ambil: {{ substr($makanan->batas_jam_ambil, 0, 5) }}
            </p>

        </a>

    @empty

        <p>Belum ada makanan yang cocok.</p>

    @endforelse

</div>

<div class="mt-8">
    {{ $makanans->links() }}
</div>

@endsection