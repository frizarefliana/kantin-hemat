@extends('layouts.app')

@section('title', 'Mitra toko')

@section('content')
<x-kelola judul="Mitra toko" :keterangan="$tokos->total().' toko terdaftar'">
    <x-slot:aksi><a href="{{ route('mitra.create') }}" class="btn-miring">Tambah mitra</a></x-slot:aksi>

    <ul class="divide-y divide-navy/30">
        @forelse ($tokos as $toko)
            <li class="grid items-center gap-x-6 gap-y-3 py-5 first:pt-0 last:pb-0 sm:grid-cols-[8rem_1fr_auto]">
                @if ($toko->foto_url)
                    <img src="{{ $toko->foto_url }}" alt="" width="1200" height="900" loading="lazy" @class(['aspect-4/3 w-32 object-cover', 'grayscale' => $toko->trashed()])>
                @else
                    <span class="flex aspect-4/3 w-32 items-center justify-center bg-pink text-base">Belum ada foto</span>
                @endif
                <div>
                    <h2 class="text-xl font-bold">{{ $toko->nama_toko }}@if ($toko->trashed()) (nonaktif)@endif</h2>
                    <p>{{ $toko->alamat }}, {{ $toko->makanans_count }} makanan</p>
                    <p>{{ $toko->user->name }}, {{ $toko->user->email }}</p>
                </div>
                <div class="flex items-center gap-6">
                    @if ($toko->trashed())
                        <form method="post" action="{{ route('mitra.pulihkan', $toko->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn-garis">Aktifkan lagi</button>
                        </form>
                    @else
                        <a href="{{ route('mitra.edit', $toko) }}" class="btn-garis">Ubah</a>
                        <x-konfirmasi :id="'nonaktif-'.$toko->id" :action="route('mitra.destroy', $toko)" tombol="Nonaktifkan" ya="Ya, nonaktifkan" :judul="'Nonaktifkan '.$toko->nama_toko.'?'">
                            <p>Toko dan makanannya tidak tampil lagi. Riwayat pesanan tetap ada, dan toko bisa diaktifkan kembali.</p>
                        </x-konfirmasi>
                    @endif
                </div>
            </li>
        @empty
            <li>Belum ada mitra toko.</li>
        @endforelse
    </ul>
</x-kelola>
<div class="px-5">{{ $tokos->links() }}</div>
@endsection
