@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<x-kelola judul="Kategori" keterangan="Kategori dipakai bersama oleh semua toko.">
    <form method="post" action="{{ route('kategori.store') }}" class="flex max-w-xl flex-wrap items-end gap-6">
        @csrf
        <label class="block grow">Kategori baru
            <input class="field" name="nama_kategori" value="{{ old('nama_kategori') }}" maxlength="100" required>
            <x-galat nama="nama_kategori" />
        </label>
        <button class="btn">Tambah</button>
    </form>

    <ul class="mt-10 divide-y divide-navy/30 border-t border-navy/30">
        @foreach ($kategoris as $kategori)
            <li class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 py-4">
                <p><strong class="text-xl">{{ $kategori->nama_kategori }}</strong><br>{{ $kategori->total ? 'Dipakai '.$kategori->total.' makanan' : 'Belum dipakai' }}</p>
                <div class="flex gap-6">
                    @if (! $kategori->milik_lain)
                        <x-konfirmasi :id="'ubah-'.$kategori->id" :action="route('kategori.update', $kategori)" method="PUT" tombol="Ubah" ya="Simpan" judul="Ubah nama kategori">
                            <x-slot:isian><label class="block w-full">Nama kategori<input class="field" name="nama_kategori" value="{{ $kategori->nama_kategori }}" maxlength="100" required></label></x-slot:isian>
                        </x-konfirmasi>
                    @endif
                    @if (! $kategori->total)
                        <x-konfirmasi :id="'hapus-'.$kategori->id" :action="route('kategori.destroy', $kategori)" :judul="'Hapus kategori '.$kategori->nama_kategori.'?'">
                            <p>Kategori ini belum dipakai makanan mana pun.</p>
                        </x-konfirmasi>
                    @endif
                    @if ($kategori->milik_lain)
                        <span class="text-base">Dipakai toko lain</span>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
</x-kelola>
@endsection
