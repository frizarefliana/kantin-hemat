@extends('layouts.app')

@section('title', $makanan->exists ? 'Ubah makanan' : 'Tambah makanan')

@section('content')
<x-kelola :judul="$makanan->exists ? 'Ubah makanan' : 'Tambah makanan'">
    <form method="post" action="{{ $makanan->exists ? route('makanan.update', $makanan) : route('makanan.store') }}" enctype="multipart/form-data" class="mx-auto grid max-w-3xl gap-x-10 gap-y-7 sm:grid-cols-2">
        @csrf
        @if ($makanan->exists) @method('PUT') @endif

        <label class="block">Nama makanan
            <input class="field" name="nama_makanan" value="{{ old('nama_makanan', $makanan->nama_makanan) }}" maxlength="100" required>
            <x-galat nama="nama_makanan" />
        </label>

        <label class="block">Kategori
            <select class="field" name="kategori_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected(old('kategori_id', $makanan->kategori_id) == $kategori->id)>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
            <x-galat nama="kategori_id" />
        </label>

        <label class="block sm:col-span-2">Deskripsi
            <textarea class="field" name="deskripsi" rows="3" maxlength="2000">{{ old('deskripsi', $makanan->deskripsi) }}</textarea>
            <x-galat nama="deskripsi" />
        </label>

        <label class="block">Harga asli (Rp)
            <input class="field" type="number" name="harga_asli" value="{{ old('harga_asli', $makanan->exists ? (float) $makanan->harga_asli : '') }}" min="1" step="any" required>
            <x-galat nama="harga_asli" />
        </label>

        <label class="block">Harga diskon (Rp)
            <input class="field" type="number" name="harga_diskon" value="{{ old('harga_diskon', $makanan->exists ? (float) $makanan->harga_diskon : '') }}" min="1" step="any" required>
            <x-galat nama="harga_diskon" />
        </label>

        <label class="block">Stok
            <input class="field" type="number" name="stok" value="{{ old('stok', $makanan->stok ?? 0) }}" min="0" required>
            <x-galat nama="stok" />
        </label>

        <label class="block">Batas jam pengambilan
            <input class="field" type="time" name="batas_jam_ambil" value="{{ old('batas_jam_ambil', substr($makanan->batas_jam_ambil ?? '', 0, 5)) }}" required>
            <x-galat nama="batas_jam_ambil" />
        </label>

        <div class="flex flex-wrap items-end gap-6 sm:col-span-2">
            @if ($makanan->foto_url)
                <img src="{{ $makanan->foto_url }}" alt="Foto saat ini" class="aspect-4/3 w-40 object-cover">
            @endif
            <label class="block grow">{{ $makanan->foto ? 'Ganti foto' : 'Foto' }} (JPG, PNG, atau WebP, maksimal 2 MB)
                <input class="field" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                <x-galat nama="foto" />
            </label>
        </div>

        <div class="flex flex-wrap items-center gap-6 sm:col-span-2">
            <button class="btn">{{ $makanan->exists ? 'Simpan perubahan' : 'Tambah makanan' }}</button>
            <a href="{{ route('makanan.saya') }}" class="tautan">Batal</a>
        </div>
    </form>
</x-kelola>
@endsection
