{{-- Label harga: harga asli dicoret hitam, harga diskon merah, dan persen hemat. --}}
@props(['makanan', 'besar' => false])
@php($persen = $makanan->persen_diskon)

<span {{ $attributes->class(['inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 bg-white', $besar ? 'px-5 py-4' : 'px-3 py-2']) }}>
    @if ($persen > 0)
        <s @class(['text-black decoration-black decoration-2', $besar ? 'text-2xl' : 'text-base'])><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
    @endif
    <span @class(['harga text-diskon', 'text-5xl' => $besar])><span class="sr-only">Harga diskon </span>@rupiah($makanan->harga_diskon)</span>
    @if ($persen > 0)
        <span @class(['whitespace-nowrap bg-diskon px-2 font-bold text-white', $besar ? 'text-lg' : 'text-sm'])>Hemat {{ $persen }}%</span>
    @endif
</span>
