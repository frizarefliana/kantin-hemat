@extends('layouts.app')

@section('title', 'Makanan saya')

@section('content')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="heading">Makanan saya</h1>
        <p class="mt-2">{{ $toko->nama_toko }}</p>
    </div>

    <a href="{{ route('makanan.create') }}" class="btn">
        + Tambah makanan
    </a>
</div>

<div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

    @forelse ($makanans as $makanan)

        <article>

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

            <h2 class="mt-3 text-xl font-semibold">
                {{ $makanan->nama_makanan }}
            </h2>

            <p class="text-sm">
                {{ $makanan->kategori->nama_kategori }}
            </p>

            <p class="mt-2 line-through text-gray-500">
                Rp{{ number_format($makanan->harga_asli, 0, ',', '.') }}
            </p>

            <p class="text-xl font-semibold text-tomato">
                Rp{{ number_format($makanan->harga_diskon, 0, ',', '.') }}
            </p>

            <p class="mt-2">
                Stok: {{ $makanan->stok }}
            </p>

            <p>
                Batas ambil: {{ substr($makanan->batas_jam_ambil, 0, 5) }}
            </p>

            @if ($makanan->stok == 0)
                <p class="text-burgundy font-semibold">
                    Stok habis
                </p>
            @endif

            <div class="mt-4 flex flex-wrap items-center gap-4">

                <a href="{{ route('makanan.edit', $makanan) }}" class="btn">
                    Edit
                </a>

                <button
                    type="button"
                    class="underline text-burgundy"
                    onclick="document.getElementById('hapus-{{ $makanan->id }}').showModal()"
                >
                    Hapus
                </button>

            </div>

            <dialog id="hapus-{{ $makanan->id }}" class="m-auto rounded-2xl p-6">

                <p class="mb-4">
                    Hapus {{ $makanan->nama_makanan }} dari daftar makanan?
                </p>

                <form
                    method="post"
                    action="{{ route('makanan.destroy', $makanan) }}"
                    class="flex gap-4"
                >
                    @csrf
                    @method('DELETE')

                    <button class="btn">Ya, hapus</button>

                    <button
                        type="button"
                        onclick="this.closest('dialog').close()"
                    >
                        Batal
                    </button>

                </form>

            </dialog>

        </article>

    @empty

        <p>Belum ada makanan. Silakan tambahkan makanan terlebih dahulu.</p>

    @endforelse

</div>

<div class="mt-8">
    {{ $makanans->links() }}
</div>

@endsection