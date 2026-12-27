@extends('layouts.app')

@section('title', 'Pesanan saya')

@section('content')
<x-kelola judul="Pesanan saya">
    @if ($pesanans->isEmpty())
        <p>Belum ada pesanan.</p>
        <a href="{{ route('makanan.index') }}" class="btn mt-6">Lihat makanan</a>
    @else
        <ul class="divide-y divide-navy/30">
            @foreach ($pesanans as $pesanan)
                @include('pesanan._baris')
            @endforeach
        </ul>
    @endif
</x-kelola>
<div class="px-5">{{ $pesanans->links() }}</div>
@endsection
