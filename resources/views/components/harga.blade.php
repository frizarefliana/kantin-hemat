{{-- Label harga: harga asli dicoret hitam, harga diskon merah, dan persen hemat.
     Kelas coret, harga-baru, dan lencana-hemat dipakai animasi di app.css. --}}
@props(['makanan', 'besar' => false])
@php($persen = $makanan->persen_diskon)

<span {{ $attributes->class(['label-harga', 'label-harga-besar' => $besar, 'inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 bg-white', $besar ? 'px-5 py-4' : 'px-3 py-2']) }}>
    @if ($persen > 0)
        <s @class(['coret text-black decoration-black decoration-2', $besar ? 'text-2xl' : 'text-base'])><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
    @endif
    <span @class(['harga-baru harga text-diskon', 'text-5xl' => $besar])><span class="sr-only">Harga diskon </span>@rupiah($makanan->harga_diskon)</span>
    @if ($persen > 0)
        <span @class(['lencana-hemat whitespace-nowrap bg-diskon px-2 font-bold text-white', $besar ? 'text-lg' : 'text-sm'])>Hemat {{ $persen }}%</span>
    @endif
</span>
