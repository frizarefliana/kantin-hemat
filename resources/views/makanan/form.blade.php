@extends('layouts.app')

@section('title', $makanan->exists ? 'Edit makanan' : 'Tambah makanan')

@section('content')

<h1 class="heading mb-6">
    {{ $makanan->exists ? 'Edit makanan' : 'Tambah makanan' }}
</h1>

<form
    method="post"
    action="{{ $makanan->exists ? route('makanan.update', $makanan) : route('makanan.store') }}"
    enctype="multipart/form-data"
    class="max-w-md space-y-4"
>
    @csrf

    @if ($makanan->exists)
        @method('PUT')
    @endif

    <label class="block">
        Nama makanan

        <input
            class="field"
            type="text"
            name="nama_makanan"
            value="{{ old('nama_makanan', $makanan->nama_makanan) }}"
            maxlength="100"
            required
        >
    </label>

    <label class="block">
        Kategori

        <select class="field" name="kategori_id" required>
            <option value="">Pilih kategori</option>

            @foreach ($kategoris as $kategori)
                <option
                    value="{{ $kategori->id }}"
                    @selected(old('kategori_id', $makanan->kategori_id) == $kategori->id)
                >
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach

        </select>
    </label>

    <label class="block">
        Deskripsi makanan

        <textarea
            class="field"
            name="deskripsi"
            rows="4"
            maxlength="2000"
        >{{ old('deskripsi', $makanan->deskripsi) }}</textarea>
    </label>

    <label class="block">
        Harga asli (Rp)

        <input
            class="field"
            type="number"
            name="harga_asli"
            value="{{ old('harga_asli', $makanan->harga_asli) }}"
            min="1"
            max="9999999999.99"
            step="0.01"
            required
        >
    </label>

    <label class="block">
        Harga diskon (Rp)

        <input
            class="field"
            type="number"
            name="harga_diskon"
            value="{{ old('harga_diskon', $makanan->harga_diskon) }}"
            min="1"
            max="9999999999.99"
            step="0.01"
            required
        >
    </label>

    <p class="text-sm text-gray-500">
        Harga diskon tidak boleh melebihi harga asli.
    </p>

    <label class="block">
        Stok makanan

        <input
            class="field"
            type="number"
            name="stok"
            value="{{ old('stok', $makanan->stok ?? 0) }}"
            min="0"
            max="2147483647"
            required
        >
    </label>

    <label class="block">
        Batas jam pengambilan

        <input
            class="field"
            type="time"
            name="batas_jam_ambil"
            value="{{ old('batas_jam_ambil', substr($makanan->batas_jam_ambil ?? '', 0, 5)) }}"
            required
        >
    </label>

    @if ($makanan->foto)
        <div>
            <p class="mb-2">Foto saat ini:</p>

            <img
                src="{{ asset('storage/'.$makanan->foto) }}"
                alt="{{ $makanan->nama_makanan }}"
                class="w-48 aspect-4/3 object-cover rounded-2xl"
            >
        </div>
    @endif

    <label class="block">
        Foto makanan (maks. 2 MB)

        <input
            class="field"
            type="file"
            name="foto"
            accept=".jpg,.jpeg,.png,.webp"
        >
    </label>

    @if ($makanan->exists)
        <p class="text-sm text-gray-500">
            Kosongkan foto jika tidak ingin menggantinya.
        </p>
    @endif

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="btn">
            {{ $makanan->exists ? 'Simpan perubahan' : 'Tambah makanan' }}
        </button>

        <a href="{{ route('makanan.saya') }}" class="underline">
            Batal
        </a>
    </div>

</form>

@endsection