{{-- Tombol perubahan status untuk penjual --}}
@foreach ($pesanan->status->tujuan('penjual') as $tujuan)
    @if ($tujuan->value === 'dibatalkan')
        <x-konfirmasi :id="'batal-'.$pesanan->id" :action="route('pesanan-masuk.update', $pesanan)" method="PATCH" tombol="Batalkan" ya="Ya, batalkan" :judul="'Batalkan '.$pesanan->nomor.'?'">
            <x-slot:isian><input type="hidden" name="status" value="dibatalkan"></x-slot:isian>
            <p>Stok akan dikembalikan sebanyak {{ $pesanan->jumlah }} porsi.</p>
        </x-konfirmasi>
    @elseif ($tujuan->value === 'selesai')
        <button type="button" data-buka="bayar-{{ $pesanan->id }}" class="btn">Terima pembayaran</button>
        <dialog id="bayar-{{ $pesanan->id }}" class="modal text-left" aria-label="Terima pembayaran {{ $pesanan->nomor }}">
            <h2 class="judul-kecil">Terima pembayaran</h2>
            <form method="post" action="{{ route('pesanan-masuk.update', $pesanan) }}" class="mt-6" data-bayar data-tagihan="{{ (float) $pesanan->total_harga }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="selesai">
                <p class="flex items-baseline justify-between">{{ $pesanan->nomor }}, total <span class="harga text-3xl">@rupiah($pesanan->total_harga)</span></p>
                <fieldset class="mt-5 flex gap-8">
                    <legend class="mb-2">Dibayar dengan</legend>
                    @foreach (App\Enums\MetodeBayar::cases() as $metode)
                        <label class="flex items-center gap-3"><input type="radio" name="metode_bayar" value="{{ $metode->value }}" class="size-5 accent-navy" @checked($pesanan->metode_bayar === $metode)> {{ $metode->label() }}</label>
                    @endforeach
                </fieldset>
                <div data-untuk="tunai" class="mt-5">
                    <label class="block">Uang yang diterima (Rp)
                        <input class="field" type="number" name="uang_diterima" min="{{ (float) $pesanan->total_harga }}" step="any" inputmode="numeric" required>
                    </label>
                    <p class="mt-3">Kembalian <strong data-kembalian>Rp0</strong></p>
                </div>
                <p data-untuk="qris" class="mt-5">Pastikan uangnya sudah masuk di aplikasi pembayaran toko sebelum menyelesaikan.</p>
                <div class="mt-7 flex flex-wrap gap-4">
                    <button class="btn">Lunas dan selesai</button>
                    <button type="button" data-tutup class="btn-garis">Kembali</button>
                </div>
            </form>
        </dialog>
    @else
        <form method="post" action="{{ route('pesanan-masuk.update', $pesanan) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="{{ $tujuan->value }}">
            <button class="btn">Siap diambil</button>
        </form>
    @endif
@endforeach
