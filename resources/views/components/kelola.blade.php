{{-- Kerangka halaman kelola untuk penjual dan mahasiswa --}}
@props(['judul', 'keterangan' => null])

<section class="pt-36">
    <div class="flex flex-wrap items-end justify-between gap-6 px-5 sm:px-16">
        <div>
            <h1 class="judul">{{ $judul }}</h1>
            @if ($keterangan)<p class="mt-3">{{ $keterangan }}</p>@endif
        </div>
        {{ $aksi ?? '' }}
    </div>
    <div data-tone="light" {{ $attributes->class('panel mt-10 bg-white p-5 sm:p-10') }}>
        {{ $slot }}
    </div>
</section>
