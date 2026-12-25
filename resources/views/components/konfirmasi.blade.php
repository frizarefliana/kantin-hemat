{{-- Tombol yang meminta konfirmasi lewat dialog sebelum mengirim form --}}
@props(['id', 'action', 'method' => 'DELETE', 'tombol' => 'Hapus', 'ya' => 'Ya, hapus', 'judul'])

<button type="button" data-buka="{{ $id }}" {{ $attributes->class('tautan') }}>{{ $tombol }}</button>
<dialog id="{{ $id }}" class="modal text-left" aria-label="{{ $judul }}">
    <h2 class="text-2xl font-bold">{{ $judul }}</h2>
    <div class="mt-3">{{ $slot }}</div>
    <form method="post" action="{{ $action }}" class="mt-7 flex flex-wrap gap-4">
        @csrf
        @method($method)
        {{ $isian ?? '' }}
        <button class="btn">{{ $ya }}</button>
        <button type="button" data-tutup class="btn-garis">Kembali</button>
    </form>
</dialog>
