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

    @if (auth()->user()?->role === 'penjual' && auth()->user()->toko)
        <nav class="mt-8 flex gap-7 overflow-x-auto px-5 pb-1 sm:px-16" aria-label="Kelola">
            @foreach (['dasbor' => 'Dasbor', 'pesanan-masuk.index' => 'Pesanan masuk', 'makanan.saya' => 'Makanan saya', 'kategori.index' => 'Kategori', 'toko.saya' => 'Toko saya'] as $rute => $label)
                <a href="{{ route($rute) }}" @class(['whitespace-nowrap underline-offset-4 hover:underline', 'underline decoration-2' => request()->routeIs($rute)])>{{ $label }}</a>
            @endforeach
        </nav>
    @endif

    <div data-tone="light" {{ $attributes->class('panel mt-10 bg-white p-5 sm:p-10') }}>
        {{ $slot }}
    </div>
</section>
