# KantinHemat

Kantin, warung, dan UMKM di sekitar kampus sering punya makanan layak konsumsi yang tidak terjual di akhir hari. KantinHemat mempertemukan mereka dengan mahasiswa yang mencari makanan murah: makanan itu dijual dengan harga diskon, dipesan lewat web, lalu diambil dan dibayar di tempat. Penjual mengelola toko, makanan, dan pesanan masuk.

Dibuat dengan Laravel 13, Blade, Tailwind CSS 4, dan SQLite.

## Menjalankan di laptop

Butuh PHP 8.3 ke atas, Composer, dan Node.js 22 ke atas.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

### Instalasi menggunakan Terminal Laragon (CMD Windows)

Jika menggunakan Terminal Laragon dengan CMD, jalankan:

```cmd
composer install
npm install
copy .env.example .env
php artisan key:generate
if not exist database\database.sqlite type nul > database\database.sqlite
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Jika sudah memiliki file `.env`, jangan menimpanya dengan `.env.example`.

Untuk Windows PowerShell, gunakan `Copy-Item` sebagai pengganti `cp` dan `New-Item` sebagai pengganti `touch` apabila file belum tersedia.

Buka http://localhost:8000. Saat mengubah tampilan, jalankan juga `npm run dev` di terminal kedua.

### Memakai MySQL/MariaDB (opsional)

Kelompok memakai SQLite. Bila suatu saat perlu pindah, buat database kosong, lalu ubah `.env` sebelum `migrate`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kantinhemat
DB_USERNAME=root
DB_PASSWORD=
```

### Sudah punya `.env` lama?

Tambahkan atau ubah dua baris ini supaya tanggal dan pesan error berbahasa Indonesia:

```
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
```
## Font Arsenica (opsional)

Font Arsenica tidak disertakan dalam repository. Jika memiliki file font tersebut dengan izin penggunaan yang sesuai, letakkan file `ArsenicaTrial-Extrabold.ttf` di folder:

`public/fonts/arsenica/`

Jika font Arsenica tidak tersedia, website tetap dapat berjalan menggunakan font cadangan Bagnard.

Jangan memasukkan file font Arsenica ke repository GitHub.

## Akun contoh

Hanya untuk uji coba, dibuat oleh `migrate --seed`. Kata sandi semuanya `password123`.

| Peran | Email |
|---|---|
| Admin (tim, menambah mitra toko) | admin@kantinhemat.test |
| Mahasiswa | mahasiswa@kantinhemat.test |
| Penjual Dapur Nusantara | penjual1@kantinhemat.test |
| Penjual Kuah Hangat | penjual2@kantinhemat.test |
| Penjual Camilan Sore | penjual3@kantinhemat.test |
| Penjual Lauk Rumahan | penjual4@kantinhemat.test |

Nama toko, harga, dan stok pada data contoh adalah karangan untuk uji coba. Batas jam pengambilannya 20.30 sampai 21.30, jadi setelah jam itu makanan tidak bisa dipesan. Untuk presentasi malam hari, ubah batas jamnya lewat akun penjual.

## Menambah mitra toko

Ada dua cara:

1. **Oleh tim:** masuk sebagai admin, buka **Mitra toko**, lalu **Tambah mitra**. Toko dan akun penjualnya dibuat sekaligus.
2. **Oleh penjual sendiri:** pilih **Daftar**, pilih peran penjual, lalu isi data toko.

Di server sungguhan akun admin tidak dibuat otomatis. Buat lewat `php artisan tinker`:

```php
App\Models\User::create(['name' => 'Nama', 'email' => 'email@contoh.id', 'password' => 'kata-sandi-kuat', 'role' => 'admin']);
```

## Pembayaran

Pembayaran dilakukan di kios dengan tunai atau QRIS, dan selalu dicatat penjual lewat **Terima pembayaran** sebelum pesanan selesai.

QR bawaan hanya contoh dan tidak bisa dipakai membayar. QRIS asli diterbitkan bank atau penyedia pembayaran untuk tiap toko. Setelah punya gambarnya, unggah di **Toko saya**.

## Menjalankan test

```bash
php artisan test
```

## Dokumen

- [Pembagian tugas](docs/pembagian-tugas.md)
- [Urutan pengerjaan](docs/project-roadmap.md)
- [Dokumentasi API](docs/api-documentation.md)
- [Aset foto](docs/image-assets.md)
- [Analisis desain Wix](docs/analisis-desain-wix.md)
- [Audit awal proyek](docs/audit-proyek.md)
