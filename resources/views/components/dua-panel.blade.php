{{-- Kartu dua warna untuk halaman masuk dan daftar --}}
@props(['judul'])

<section class="pt-36">
    <h1 class="judul px-5 text-center">{{ $judul }}</h1>
    <div data-tone="light" class="mx-4 mt-12 grid max-w-5xl md:grid-cols-[1fr_1.6fr] sm:mx-10 lg:mx-auto">
        <div class="relative bg-white p-8 sm:p-12">
            {{ $samping }}
            <span class="absolute right-0 top-1/2 hidden h-28 w-14 -translate-y-1/2 rounded-l-full bg-pink md:block" aria-hidden="true"></span>
        </div>
        <div class="bg-pink p-8 sm:p-14">{{ $slot }}</div>
    </div>
</section>
