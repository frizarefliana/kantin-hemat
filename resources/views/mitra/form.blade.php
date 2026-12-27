@extends('layouts.app')

@section('title', $toko->exists ? 'Ubah mitra' : 'Tambah mitra')

@section('content')
<x-kelola :judul="$toko->exists ? 'Ubah mitra' : 'Tambah mitra'">
    <form method="post" action="{{ $toko->exists ? route('mitra.update', $toko) : route('mitra.store') }}" enctype="multipart/form-data" class="mx-auto grid max-w-3xl gap-x-10 gap-y-7 sm:grid-cols-2">
        @csrf
        @if ($toko->exists) @method('PUT') @endif

        <h2 class="judul-kecil sm:col-span-2">Data toko</h2>
        @foreach (['nama_toko' => 'Nama toko', 'alamat' => 'Alamat atau nomor kios', 'kontak' => 'Nomor kontak', 'jam_buka' => 'Jam buka, contoh 08.00-20.00'] as $name => $label)
            <label class="block">{{ $label }}
                <input class="field" name="{{ $name }}" value="{{ old($name, $toko->$name) }}" required>
                <x-galat :nama="$name" />
            </label>
        @endforeach
        <label class="block sm:col-span-2">{{ $toko->foto ? 'Ganti foto' : 'Foto toko' }} (JPG, PNG, atau WebP, maksimal 2 MB)
            <input class="field" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
            <x-galat nama="foto" />
        </label>

        @unless ($toko->exists)
            <h2 class="judul-kecil mt-4 sm:col-span-2">Akun penjual</h2>
            <label class="block">Nama penjual
                <input class="field" name="name" value="{{ old('name') }}" maxlength="100" required>
                <x-galat nama="name" />
            </label>
            <label class="block">Email untuk masuk
                <input class="field" type="email" name="email" value="{{ old('email') }}" autocomplete="off" required>
                <x-galat nama="email" />
            </label>
            <label class="block">Kata sandi awal, minimal 8 karakter
                <input class="field" type="password" name="password" minlength="8" autocomplete="new-password" required>
                <x-galat nama="password" />
            </label>
            <p class="self-end">Berikan email dan kata sandi ini ke penjual. Makanan dan QRIS diisi dari akun penjual.</p>
        @endunless

        <div class="flex flex-wrap items-center gap-6 sm:col-span-2">
            <button class="btn">{{ $toko->exists ? 'Simpan perubahan' : 'Tambah mitra' }}</button>
            <a href="{{ route('mitra.index') }}" class="tautan">Batal</a>
        </div>
    </form>
</x-kelola>
@endsection
