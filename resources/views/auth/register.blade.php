@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
@php($peran = old('role', request('peran') === 'penjual' ? 'penjual' : 'mahasiswa'))
<x-dua-panel judul="Buat akun">
    <x-slot:samping>
        <h2 class="judul-kecil">Sudah punya akun?</h2>
        <p class="mt-5">Masuk untuk melihat pesanan atau mengelola toko.</p>
        <a href="{{ route('login') }}" class="tautan mt-6 inline-block">Masuk</a>
    </x-slot:samping>

    <form method="post" action="{{ route('register') }}" class="space-y-7">
        @csrf
        <fieldset>
            <legend>Daftar sebagai</legend>
            <div class="mt-3 flex flex-wrap gap-x-8 gap-y-3">
                @foreach (['mahasiswa' => 'Mahasiswa, ingin memesan', 'penjual' => 'Penjual, ingin berjualan'] as $nilai => $label)
                    <label class="flex items-center gap-3"><input type="radio" name="role" value="{{ $nilai }}" class="size-5 accent-navy" @checked($peran === $nilai)> {{ $label }}</label>
                @endforeach
            </div>
            <x-galat nama="role" />
        </fieldset>
        <label class="block">Nama
            <input class="field" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required>
            <x-galat nama="name" />
        </label>
        <label class="block">Email
            <input class="field" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            <x-galat nama="email" />
        </label>
        <div class="grid gap-7 sm:grid-cols-2">
            <label class="block">Kata sandi, minimal 8 karakter
                <input class="field" type="password" name="password" minlength="8" autocomplete="new-password" required>
                <x-galat nama="password" />
            </label>
            <label class="block">Ulangi kata sandi
                <input class="field" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
            </label>
        </div>
        <button class="btn">Buat akun</button>
    </form>
</x-dua-panel>
@endsection
