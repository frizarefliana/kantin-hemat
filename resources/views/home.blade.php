@extends('layouts.app')

@section('title', 'Makanan kantin, harga hemat')

@section('content')

{{-- 1. Hero --}}
<section class="relative pt-24 sm:pt-20">
    <h1 class="judul-hero relative z-10 whitespace-nowrap text-center">KantinHemat.</h1>

    <div class="relative mx-4 -mt-[6vw] sm:mx-10">
        <img
            src="{{ asset('images/hero/hero-1920.webp') }}"
            srcset="{{ asset('images/hero/hero-960.webp') }} 960w, {{ asset('images/hero/hero-1920.webp') }} 1920w"
            sizes="(min-width: 640px) calc(100vw - 5rem), 100vw"
            alt="Meja penuh hidangan dilihat dari atas: mi kuah, lumpia, salad, dan nasi"
            width="1920" height="1080" fetchpriority="high"
            class="potong aspect-4/5 w-full object-cover sm:aspect-video"
        >
        <a href="{{ route('makanan.index') }}" class="btn-miring absolute -bottom-6 right-6 z-10 sm:right-[8%]">Lihat makanan</a>
    </div>
</section>

{{-- Teks berjalan --}}
<div class="overflow-hidden pb-6 pt-20 sm:pt-24">
<div class="pita -mx-[5%] -rotate-2 bg-pink py-3 text-navy" role="note" aria-label="Makanan layak konsumsi, harga diskon, ambil di tempat, kurangi makanan terbuang">
    <div class="pita-isi flex w-max" aria-hidden="true">
        @foreach (range(1, 2) as $salinan)
            <p class="flex shrink-0 items-center">
                @foreach (range(1, 2) as $ulang)
                    @foreach (['Makanan layak konsumsi', 'Harga diskon', 'Ambil di tempat', 'Kurangi makanan terbuang'] as $kata)
                        <span class="whitespace-nowrap px-6 font-script text-3xl tracking-normal sm:text-4xl">{{ $kata }}</span>
                        <span class="text-xl">&#10022;</span>
                    @endforeach
                @endforeach
            </p>
        @endforeach
    </div>
</div>
</div>

{{-- 2. Tentang --}}
<section class="relative overflow-x-clip px-5 py-36 sm:py-44">
    <img src="{{ asset('images/hero/mangkuk-1.webp') }}" alt="" width="760" height="760" loading="lazy"
        class="absolute -left-24 top-20 w-52 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)] sm:w-72 lg:-left-28 lg:top-28 lg:w-80 xl:-left-16 xl:w-96">
    <img src="{{ asset('images/hero/mangkuk-2.webp') }}" alt="" width="760" height="760" loading="lazy"
        class="absolute -right-24 bottom-6 w-48 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)] sm:w-64 lg:bottom-10 lg:w-72 xl:-right-14 xl:w-88">

    <div class="relative mx-auto max-w-xl pb-32 pt-44 text-center sm:pb-40 sm:pt-56 lg:py-0">
        <h2 class="judul">Masih enak,<br>lebih hemat</h2>
        <p class="mt-10">KantinHemat mempertemukan mahasiswa dengan makanan kantin yang masih tersedia hari ini. Harganya dipotong, stoknya terlihat, dan makanannya diambil langsung di kios sebelum batas jamnya.</p>
        <a href="#cara-pesan" class="mt-10 inline-block tracking-[.14em] hover:underline">Cara pesan &gt;</a>
    </div>
</section>

{{-- 3. Unggulan --}}
@if ($unggulan->isNotEmpty())
    <section data-tone="light" class="panel lekuk bg-pink px-5 pb-28 pt-28 sm:px-12">
        <div class="mx-auto max-w-3xl text-center">
            <h2 class="judul">Paling hemat hari ini</h2>
            <p class="mt-7">Potongan harga terbesar yang stoknya masih ada.</p>
        </div>

        <div class="mx-auto mt-16 grid max-w-6xl grid-cols-2 gap-x-5 gap-y-12 lg:grid-cols-4 lg:gap-x-12">
            @foreach ($unggulan as $makanan)
                <x-kartu-makanan :makanan="$makanan" bentuk="bulat" />
            @endforeach
        </div>

        <a href="{{ route('makanan.index') }}" class="btn-miring absolute -bottom-7 left-1/2 -ml-32 w-64">Semua makanan</a>
    </section>
@endif

{{-- 4. Kategori --}}
@if ($kategoris->isNotEmpty())
    <section class="mx-auto max-w-5xl px-5 py-40 text-center">
        <h2 class="judul">Mau makan apa?</h2>
        <ul class="mt-14 flex flex-wrap justify-center gap-x-10 gap-y-4 text-4xl sm:text-6xl">
            @foreach ($kategoris as $kategori)
                <li>
                    <a href="{{ route('makanan.index', ['kategori_id' => $kategori->id]) }}" class="decoration-2 underline-offset-8 transition-colors hover:text-pink hover:underline">
                        {{ $kategori->nama_kategori }}<sup class="ml-1 text-lg">{{ $kategori->makanans_count }}</sup>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- 5. Katalog pilihan --}}
<section class="px-5 sm:px-10">
    <h2 class="judul text-center text-pink">Baru di katalog</h2>
    @if ($pilihan->isNotEmpty())
        <div class="mx-auto mt-16 grid max-w-7xl grid-cols-2 gap-x-5 gap-y-14 lg:grid-cols-4 lg:gap-x-8">
            @foreach ($pilihan as $makanan)
                <x-kartu-makanan :makanan="$makanan" />
            @endforeach
        </div>
    @else
        <p class="mt-10 text-center">Belum ada makanan lain hari ini. Coba lihat lagi nanti.</p>
    @endif
</section>

{{-- 6. Cara pesan --}}
<section id="cara-pesan" data-tone="light" class="panel lekuk mt-40 bg-white px-6 pb-20 pt-28 sm:px-12">
    <h2 class="judul text-center">Cara pesan</h2>
    <ol class="mx-auto mt-14 grid max-w-6xl gap-10 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Pilih makanan', 'Cari di katalog, lalu cek harga, sisa stok, dan batas jam pengambilan.'],
            ['Tentukan jumlah', 'Total harga dihitung otomatis. Periksa lagi sebelum mengirim pesanan.'],
            ['Tunggu disiapkan', 'Penjual mengubah status menjadi siap diambil saat makananmu sudah ada.'],
            ['Ambil di kios', 'Datang sebelum batas jam, bayar di kios, dan pesanan selesai.'],
        ] as $i => [$judul, $isi])
            <li>
                <span class="judul-kecil text-5xl" aria-hidden="true">{{ $i + 1 }}</span>
                <h3 class="mt-4 text-xl font-bold">{{ $judul }}</h3>
                <p class="mt-2">{{ $isi }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- 7. Galeri --}}
<section class="pt-36" data-galeri>
    <h2 class="judul text-center">Dari dapur kantin</h2>
    <div class="relative mt-14">
        <ul class="galeri flex gap-6 overflow-x-auto px-4 sm:px-10" tabindex="0" aria-label="Galeri foto makanan">
            @foreach (config('galeri') as [$berkas, $keterangan, $lebar, $tinggi])
                <li class="shrink-0 snap-center">
                    <img src="{{ asset("images/gallery/{$berkas}.webp") }}" alt="{{ $keterangan }}" width="{{ $lebar }}" height="{{ $tinggi }}" loading="lazy" class="h-64 w-auto sm:h-80">
                </li>
            @endforeach
        </ul>
        <button type="button" data-arah="-1" aria-label="Foto sebelumnya" class="absolute left-6 top-1/2 size-12 -translate-y-1/2 rounded-full bg-navy text-2xl leading-none sm:left-14">&lsaquo;</button>
        <button type="button" data-arah="1" aria-label="Foto berikutnya" class="absolute right-6 top-1/2 size-12 -translate-y-1/2 rounded-full bg-navy text-2xl leading-none sm:right-14">&rsaquo;</button>
    </div>
</section>

@endsection
