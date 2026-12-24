{{-- Form pesan di halaman detail makanan --}}
<div id="pesan" class="mt-8 scroll-mt-28">
    @if ($makanan->stok < 1)
        <p class="font-bold">Makanan ini sudah habis. Coba lihat makanan lain.</p>
    @elseif ($makanan->lewatBatasAmbil())
        <p class="font-bold">Batas jam pengambilan hari ini sudah lewat, jadi makanan ini tidak bisa dipesan lagi.</p>
    @elseif (auth()->guest())
        <a href="{{ route('pesanan.mulai', $makanan) }}" class="btn">Masuk untuk memesan</a>
    @elseif (auth()->user()->role !== 'mahasiswa')
        <p>Pemesanan hanya untuk akun mahasiswa.</p>
    @else
        <form method="post" action="{{ route('pesanan.store', $makanan) }}" data-pesan data-harga="{{ (float) $makanan->harga_diskon }}">
            @csrf
            <input type="hidden" name="token" value="{{ old('token', (string) Str::uuid()) }}">

            <label for="jumlah" class="block">Jumlah porsi</label>
            <div class="mt-2 flex items-center">
                <button type="button" data-ubah="-1" aria-label="Kurangi" class="size-12 border border-navy text-2xl leading-none">&minus;</button>
                <input id="jumlah" type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="{{ min(100, $makanan->stok) }}" required inputmode="numeric"
                    class="h-12 w-20 border-y border-navy bg-white text-center text-xl [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
                <button type="button" data-ubah="1" aria-label="Tambah" class="size-12 border border-navy text-2xl leading-none">+</button>
            </div>
            <x-galat nama="jumlah" />
            <x-galat nama="token" />

            <fieldset class="mt-7">
                <legend>Bayar di kios dengan</legend>
                <div class="mt-2 flex gap-8">
                    @foreach (App\Enums\MetodeBayar::cases() as $metode)
                        <label class="flex items-center gap-3"><input type="radio" name="metode_bayar" value="{{ $metode->value }}" class="size-5 accent-navy" @checked(old('metode_bayar', 'tunai') === $metode->value)> {{ $metode->label() }}</label>
                    @endforeach
                </div>
                <x-galat nama="metode_bayar" />
            </fieldset>

            <p class="mt-7 flex items-baseline justify-between border-t border-navy pt-5">Total
                <span class="harga text-4xl" data-total>@rupiah($makanan->harga_diskon)</span>
            </p>

            <button type="button" data-buka="konfirmasi-pesan" class="btn mt-6 w-full">Pesan</button>

            <dialog id="konfirmasi-pesan" class="modal" aria-label="Periksa pesanan">
                <h2 class="judul-kecil">Periksa pesanan</h2>
                <dl class="mt-6 space-y-3">
                    <div class="flex justify-between gap-6"><dt class="whitespace-nowrap">Makanan</dt><dd class="text-right font-bold">{{ $makanan->nama_makanan }}</dd></div>
                    <div class="flex justify-between gap-6"><dt class="whitespace-nowrap">Jumlah</dt><dd class="font-bold"><span data-jumlah>1</span> porsi</dd></div>
                    <div class="flex justify-between gap-6"><dt class="whitespace-nowrap">Ambil di</dt><dd class="text-right font-bold">{{ $makanan->toko->nama_toko }}, sebelum {{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</dd></div>
                    <div class="flex items-baseline justify-between gap-6 border-t border-navy pt-3"><dt class="whitespace-nowrap">Bayar di kios</dt><dd class="harga text-3xl" data-total>@rupiah($makanan->harga_diskon)</dd></div>
                </dl>
                <div class="mt-8 flex flex-wrap gap-4">
                    <button class="btn">Kirim pesanan</button>
                    <button type="button" data-tutup class="btn-garis">Ubah lagi</button>
                </div>
            </dialog>
        </form>
    @endif
</div>
