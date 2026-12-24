@extends('layouts.app')

@section('title', $toko ? 'Toko saya' : 'Daftarkan toko')

@section('content')
<x-kelola :judul="$toko ? 'Toko saya' : 'Daftarkan toko'" :keterangan="$toko ? null : 'Isi data toko dulu, setelah itu kamu bisa menambah makanan.'">
    @if ($toko)
        <x-slot:aksi><a href="{{ route('toko.show', $toko) }}" class="tautan">Lihat halaman toko</a></x-slot:aksi>
    @endif

    <form method="post" action="{{ route('toko.saya') }}" enctype="multipart/form-data" class="mx-auto grid max-w-3xl gap-x-10 gap-y-7 sm:grid-cols-2">
        @csrf
        @foreach (['nama_toko' => 'Nama toko', 'alamat' => 'Alamat atau nomor kios', 'kontak' => 'Nomor kontak', 'jam_buka' => 'Jam buka, contoh 08.00-20.00'] as $name => $label)
            <label class="block">{{ $label }}
                <input class="field" name="{{ $name }}" value="{{ old($name, $toko?->$name) }}" required>
                <x-galat :nama="$name" />
            </label>
        @endforeach

        <div class="flex flex-wrap items-end gap-6 sm:col-span-2">
            @if ($toko?->foto_url)
                <img src="{{ $toko->foto_url }}" alt="Foto saat ini" class="aspect-4/3 w-40 object-cover">
            @endif
            <label class="block grow">{{ $toko?->foto ? 'Ganti foto' : 'Foto toko' }} (JPG, PNG, atau WebP, maksimal 2 MB)
                <input class="field" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                <x-galat nama="foto" />
            </label>
        </div>

        <div class="flex flex-wrap items-end gap-6 sm:col-span-2">
            @if ($toko?->qris)
                <img src="{{ asset('storage/'.$toko->qris) }}" alt="QRIS saat ini" class="w-40">
            @endif
            <label class="block grow">{{ $toko?->qris ? 'Ganti QRIS' : 'QRIS toko' }} (gambar dari bank atau aplikasi pembayaranmu, maksimal 2 MB)
                <input class="field" type="file" name="qris" accept=".jpg,.jpeg,.png,.webp">
                <x-galat nama="qris" />
            </label>
        </div>

        <div class="sm:col-span-2"><button class="btn">{{ $toko ? 'Simpan perubahan' : 'Daftarkan toko' }}</button></div>
    </form>

    @if ($toko)
        <div class="mx-auto mt-12 max-w-3xl border-t border-navy/30 pt-6">
            <x-konfirmasi id="hapus-toko" :action="route('toko.saya')" tombol="Hapus toko" :judul="'Hapus '.$toko->nama_toko.'?'">
                <p>Toko dan semua makanannya tidak akan tampil lagi. Kamu bisa mendaftarkannya kembali nanti.</p>
            </x-konfirmasi>
        </div>
    @endif
</x-kelola>
@endsection
