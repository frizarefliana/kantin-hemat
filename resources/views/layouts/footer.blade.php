<footer data-tone="light" class="lekuk relative mt-28 bg-pink">
    <div class="grid gap-14 px-5 pb-10 pt-28 sm:px-16 lg:grid-cols-[1fr_1.1fr]">
        <div class="max-w-md">
            @guest
                <h2 class="judul">Masih ada makanan tersisa?</h2>
                <p class="mt-6">Daftarkan kantin, warung, atau usaha makananmu. Jual makanan yang belum habis dengan harga diskon sebelum terbuang.</p>
                <a href="{{ route('register', ['peran' => 'penjual']) }}" class="btn mt-8">Daftar sebagai penjual</a>
            @else
                <h2 class="judul">Lapar lagi?</h2>
                <p class="mt-6">Stok berubah sepanjang hari. Lihat apa saja yang masih bisa dipesan sekarang.</p>
                <a href="{{ route('makanan.index') }}" class="btn mt-8">Lihat makanan</a>
            @endguest
        </div>

        <div class="flex flex-col justify-end">
            <nav class="mb-6 flex flex-wrap gap-x-8 gap-y-2" aria-label="Tautan bawah">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <a href="{{ route('makanan.index') }}" class="hover:underline">Makanan</a>
                <a href="{{ route('toko.index') }}" class="hover:underline">Toko</a>
                <a href="{{ route('home') }}#cara-pesan" class="hover:underline">Cara pesan</a>
            </nav>
            <p class="font-script text-[12.5vw] leading-none tracking-normal sm:text-[11.5vw] lg:text-[6.6vw]" aria-hidden="true">KantinHemat.</p>
        </div>
    </div>

    <p class="bg-rose px-5 py-2.5 text-base sm:px-16">&copy; {{ now()->year }} KantinHemat. Proyek mahasiswa, dibuat untuk tugas kuliah.
        <span class="block sm:inline">Font: Arsenica Family by <a href="http://www.zetafonts.com/collection/6238" class="underline underline-offset-2">Zetafonts</a>.</span></p>
</footer>
