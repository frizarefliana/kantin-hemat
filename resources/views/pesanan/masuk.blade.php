@extends('layouts.app')

@section('title', 'Pesanan masuk')

@section('content')
<x-kelola judul="Pesanan masuk" :keterangan="$toko->nama_toko">
    <nav class="mb-7 flex flex-wrap gap-x-7 gap-y-2 border-b border-navy/30 pb-5" aria-label="Saring status">
        <a href="{{ route('pesanan-masuk.index') }}" @class(['hover:underline', 'font-bold underline' => ! $status])>Semua ({{ $jumlah->sum() }})</a>
        @foreach (App\Enums\StatusPesanan::cases() as $s)
            <a href="{{ route('pesanan-masuk.index', ['status' => $s->value]) }}" @class(['hover:underline', 'font-bold underline' => $status === $s])>{{ $s->label() }} ({{ $jumlah[$s->value] ?? 0 }})</a>
        @endforeach
    </nav>
    <x-galat nama="status" /><x-galat nama="uang_diterima" /><x-galat nama="metode_bayar" />

    <ul class="divide-y divide-navy/30">
        @forelse ($pesanans as $pesanan)
            @include('pesanan._baris-masuk')
        @empty
            <li>Tidak ada pesanan {{ $status ? 'dengan status ini' : 'masuk' }}.</li>
        @endforelse
    </ul>
</x-kelola>
<div class="px-5">{{ $pesanans->links() }}</div>
@endsection
