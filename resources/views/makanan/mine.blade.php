@extends('layouts.app')

@section('title', 'Makanan saya')

@section('content')
<x-kelola judul="Makanan saya" :keterangan="$toko->nama_toko">
    <x-slot:aksi><a href="{{ route('makanan.create') }}" class="btn-miring">Tambah makanan</a></x-slot:aksi>

    <ul class="divide-y divide-navy/30">
        @forelse ($makanans as $makanan)
            <li class="grid items-center gap-x-6 gap-y-3 py-5 first:pt-0 last:pb-0 sm:grid-cols-[8rem_1fr_auto]">
                @if ($makanan->foto_url)
                    <img src="{{ $makanan->foto_url }}" alt="" width="1200" height="900" loading="lazy" class="aspect-4/3 w-32 object-cover">
                @else
                    <span class="flex aspect-4/3 w-32 items-center justify-center bg-pink text-base">Belum ada foto</span>
                @endif
                <div>
                    <h2 class="text-xl font-bold">{{ $makanan->nama_makanan }}</h2>
                    <p>{{ $makanan->kategori->nama_kategori }}, ambil sebelum {{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</p>
                    <p>
    @if ($makanan->harga_diskon < $makanan->harga_asli)
        <s class="text-base text-black">@rupiah($makanan->harga_asli)</s>
        <strong class="text-diskon">@rupiah($makanan->harga_diskon)</strong>
    @else
        <strong class="text-diskon">@rupiah($makanan->harga_diskon)</strong>
    @endif
    , {{ $makanan->stok > 0 ? 'stok '.$makanan->stok : 'stok habis' }}
</p>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('makanan.edit', $makanan) }}" class="btn-garis">Ubah</a>
                    <x-konfirmasi :id="'hapus-'.$makanan->id" :action="route('makanan.destroy', $makanan)" :judul="'Hapus '.$makanan->nama_makanan.'?'">
                        <p>Makanan ini tidak akan tampil lagi di katalog.</p>
                    </x-konfirmasi>
                </div>
            </li>
        @empty
            <li>Belum ada makanan. Tambahkan makanan pertama supaya mahasiswa bisa memesan.</li>
        @endforelse
    </ul>
</x-kelola>
<div class="px-5">{{ $makanans->links() }}</div>
@endsection
