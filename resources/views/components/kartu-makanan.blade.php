{{-- Kartu makanan. bentuk="bulat" untuk homepage, bentuk="kotak" untuk katalog. --}}
@props(['makanan', 'bentuk' => 'kotak', 'toko' => true])

<a href="{{ route('makanan.show', $makanan) }}" class="group block text-center">
    <div @class([
        'overflow-hidden bg-rose',
        'mx-auto aspect-square w-full max-w-60 rounded-full' => $bentuk === 'bulat',
        'potong aspect-4/3 w-full' => $bentuk === 'kotak',
    ])>
        @if ($makanan->foto_url)
            <img src="{{ $makanan->foto_url }}" alt="{{ $makanan->nama_makanan }}" width="1200" height="900" loading="lazy"
                @class(['h-full w-full object-cover transition duration-500 group-hover:scale-105', 'grayscale' => $makanan->stok < 1])>
        @else
            <span class="flex h-full items-center justify-center text-navy">Belum ada foto</span>
        @endif
    </div>

    <h3 class="mt-5 text-xl leading-tight group-hover:underline">{{ $makanan->nama_makanan }}</h3>

    @if ($toko)
        <p class="mt-1 text-base opacity-85">{{ $makanan->toko->nama_toko }}</p>
    @endif

    <p class="mt-2 flex flex-wrap items-baseline justify-center gap-x-3">
        <span class="harga">@rupiah($makanan->harga_diskon)</span>
        @if ($makanan->harga_asli > $makanan->harga_diskon)
            <s class="text-base opacity-75"><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
        @endif
    </p>

    <p class="mt-1 text-base">
        @if ($makanan->stok > 0)
            <span @class(['inline-block', 'stok-menipis' => $makanan->stok <= 3])>Sisa {{ $makanan->stok }},</span>
            <span class="inline-block">ambil sebelum {{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</span>
        @else
            <strong>Stok habis</strong>
        @endif
    </p>
</a>
