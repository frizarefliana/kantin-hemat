@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<x-dua-panel judul="Selamat datang lagi">
    <x-slot:samping>
        <h2 class="judul-kecil">Belum punya akun?</h2>
        <p class="mt-5">Daftar sebagai mahasiswa untuk memesan, atau sebagai penjual untuk membuka toko.</p>
        <a href="{{ route('register') }}" class="tautan mt-6 inline-block">Buat akun</a>
    </x-slot:samping>

    <form method="post" action="{{ route('login') }}" class="space-y-7">
        @csrf
        <label class="block">Email
            <input class="field" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            <x-galat nama="email" />
        </label>
        <label class="block">Kata sandi
            <input class="field" type="password" name="password" autocomplete="current-password" required>
            <x-galat nama="password" />
        </label>
        <label class="flex items-center gap-3"><input type="checkbox" name="remember" value="1" class="size-5 accent-navy"> Ingat saya</label>
        <button class="btn">Masuk</button>
    </form>
</x-dua-panel>
@endsection
