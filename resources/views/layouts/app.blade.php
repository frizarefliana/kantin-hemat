<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Beli makanan layak konsumsi yang belum terjual dari kantin dan warung sekitar kampus dengan harga diskon, lalu ambil di tempat.">
    <meta name="theme-color" content="#110983">

    <title>@yield('title') | KantinHemat</title>

    @vite(['resources/css/app.css', 'resources/css/animasi.css', 'resources/js/app.js', 'resources/js/animasi.js'])

    {{-- Perpindahan halaman memudar halus (Chrome dan Edge). Harus langsung di sini supaya selalu terbaca. --}}
    <style>
        @view-transition { navigation: auto; }
        @media (prefers-reduced-motion: reduce) { @view-transition { navigation: none; } }
    </style>
</head>

<body class="flex min-h-screen flex-col overflow-x-clip">
    <a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-white focus:p-3 focus:text-navy">Lewati ke isi</a>

    {{-- Logo dan tautan ikut tergulir, hanya tombol menu yang tetap di layar. --}}
    <header class="absolute inset-x-0 top-0 z-40 flex items-start justify-between px-5 pt-4 sm:px-16 sm:pt-5">
        <a href="{{ route('home') }}" class="block leading-tight">
            <span class="judul-kecil">KantinHemat.</span>
            <span class="hidden text-base sm:block">Makanan layak, harga diskon</span>
        </a>

        <button type="button" data-buka="menu" aria-label="Buka menu"
            class="fixed right-5 top-4 flex size-14 flex-col items-center justify-center gap-2 rounded-full bg-navy text-white sm:right-16 sm:top-5 md:left-1/2 md:right-auto md:-translate-x-1/2">
            <span class="h-0.5 w-8 bg-current"></span>
            <span class="h-0.5 w-8 bg-current"></span>
        </button>

        <nav class="hidden items-center gap-7 pt-2 md:flex" aria-label="Akun">
            @include('layouts.akun')
        </nav>
    </header>

    <dialog id="menu" class="laci" aria-label="Menu">
        <div class="flex min-h-full flex-col">
            <button type="button" data-tutup aria-label="Tutup menu" class="ml-auto size-11 text-4xl leading-none">&times;</button>

            <nav class="struk mx-auto mt-4 flex w-full max-w-72 flex-col items-center gap-7 bg-white pt-12 text-xl" aria-label="Utama">
                <a href="{{ route('home') }}" @class(['hover:underline', 'underline' => request()->routeIs('home')])>Beranda</a>
                <a href="{{ route('makanan.index') }}" @class(['hover:underline', 'underline' => request()->routeIs('makanan.index', 'makanan.show')])>Makanan</a>
                <a href="{{ route('toko.index') }}" @class(['hover:underline', 'underline' => request()->routeIs('toko.index', 'toko.show')])>Toko</a>
                @include('layouts.akun')
            </nav>

            @auth
                <p class="mt-auto pt-10 text-center text-base">Masuk sebagai {{ auth()->user()->name }}</p>
            @endauth
        </div>
    </dialog>

    @if (session('ok'))
        <p role="status" class="pesan">{{ session('ok') }}</p>
    @endif
    @if (session('error'))
        <p role="alert" class="pesan bg-rose">{{ session('error') }}</p>
    @endif

    <main id="isi" class="grow">
        @yield('content')
    </main>

    @include('layouts.footer')
</body>
</html>
