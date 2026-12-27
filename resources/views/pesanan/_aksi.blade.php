{{-- Tombol perubahan status untuk penjual --}}
@foreach ($pesanan->status->tujuan('penjual') as $tujuan)
    @if ($tujuan->value === 'dibatalkan')
        <x-konfirmasi :id="'batal-'.$pesanan->id" :action="route('pesanan-masuk.update', $pesanan)" method="PATCH" tombol="Batalkan" ya="Ya, batalkan" :judul="'Batalkan '.$pesanan->nomor.'?'">
            <x-slot:isian><input type="hidden" name="status" value="dibatalkan"></x-slot:isian>
            <p>Stok akan dikembalikan sebanyak {{ $pesanan->jumlah }} porsi.</p>
        </x-konfirmasi>
    @else
        <form method="post" action="{{ route('pesanan-masuk.update', $pesanan) }}">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="{{ $tujuan->value }}">
            <button class="btn">{{ $tujuan->value === 'selesai' ? 'Sudah diambil' : 'Siap diambil' }}</button>
        </form>
    @endif
@endforeach
