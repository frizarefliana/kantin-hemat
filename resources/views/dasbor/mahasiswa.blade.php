@extends('layouts.app')

@section('title', 'Akun saya')

@section('content')
<x-kelola :judul="'Halo, '.Str::before($user->name, ' ')" keterangan="Profil dan pesanan yang sedang berjalan.">
    <section>
        <h2 class="judul-kecil">Pesanan berjalan</h2>
        <ul class="mt-6 divide-y divide-navy/30">
            @forelse ($aktif as $pesanan)
                @include('pesanan._baris')
            @empty
                <li>Tidak ada pesanan yang sedang berjalan. <a href="{{ route('makanan.index') }}" class="tautan">Lihat makanan</a></li>
            @endforelse
        </ul>
        <p class="mt-6"><a href="{{ route('pesanan.index') }}" class="tautan">Riwayat pesanan</a> ({{ $selesai }} selesai)</p>
    </section>

    <section class="mt-10 border-t border-navy/30 pt-8">
        <h2 class="judul-kecil">Profil</h2>
        <form method="post" action="{{ route('akun.simpan') }}" class="mt-6 grid max-w-3xl items-end gap-x-10 gap-y-7 sm:grid-cols-2">
            @csrf
            @method('PUT')
            <label class="block">Nama
                <input class="field" name="name" value="{{ old('name', $user->name) }}" maxlength="100" autocomplete="name" required>
                <x-galat nama="name" />
            </label>
            <p>Email<br><span class="mt-1 block py-2">{{ $user->email }}</span></p>
            <div><button class="btn">Simpan profil</button></div>
        </form>
    </section>
</x-kelola>
@endsection
