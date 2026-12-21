@extends('layouts.app')
@section('title', 'Toko saya')
@section('content')
<form method="post" enctype="multipart/form-data" class="max-w-md space-y-4">@csrf
<h1 class="heading">{{ $toko ? 'Profil toko' : 'Daftarkan toko' }}</h1>
@foreach (['nama_toko' => 'Nama toko', 'alamat' => 'Alamat', 'kontak' => 'Nomor kontak', 'jam_buka' => 'Jam buka (contoh: 08.00-20.00)'] as $name => $label)
<label class="block">{{ $label }} <input class="field" name="{{ $name }}" value="{{ old($name, $toko?->$name) }}" required></label>
@endforeach
<label class="block">Foto (maks. 2 MB) <input class="field" type="file" name="foto" accept="image/*"></label>
<button class="btn">Simpan toko</button>
</form>
@if ($toko)
<button class="mt-8 py-2 underline text-burgundy" onclick="document.getElementById('hapus').showModal()">Hapus toko</button>
<dialog id="hapus" class="m-auto rounded-2xl p-6">
<p class="mb-4">Hapus {{ $toko->nama_toko }} dari daftar toko?</p>
<form method="post" action="{{ route('toko.saya') }}" class="flex gap-4">@csrf @method('DELETE')
<button class="btn">Ya, hapus</button><button type="button" onclick="this.closest('dialog').close()">Batal</button>
</form>
</dialog>
@endif
@endsection
