# Pembagian Tugas KantinHemat

Panduan kerja lengkap untuk 3 anggota: siapa mengerjakan apa, urutannya, perintahnya, cara memeriksanya, dan seluruh kodenya.

**Daftar isi**

1. [Anggota dan bagiannya](#1-anggota-dan-bagiannya)
2. [Backend dan frontend per modul](#2-backend-dan-frontend-per-modul)
3. [Urutan pengerjaan](#3-urutan-pengerjaan)
4. [Langkah 0: persiapan](#4-langkah-0-persiapan)
5. [Langkah 1 sampai 8](#5-langkah-1-sampai-8), termasuk [tambahan animasi](#tambahan-animasi-dan-tampilan)
6. [Langkah 9: pengujian bersama dan presentasi](#6-langkah-9-pengujian-bersama-dan-presentasi)
7. [Aturan bersama](#7-aturan-bersama)
8. [Kode lengkap per langkah](#8-kode-lengkap-per-langkah)

> Kode langkah 1 sampai 8 ditulis dengan bantuan AI, dan commit-nya tercatat atas nama Claude. Tugas tiap anggota adalah memasang, menguji, memahami, dan menyesuaikan bagiannya. Periksa juga aturan dosen tentang penggunaan AI.

---

## 1. Anggota dan bagiannya

| Anggota | Peran utama | Sudah dikerjakan sebelumnya | Langkah yang dikerjakan sekarang |
|---|---|---|---|
| **Friza Refliana Muflih** | Koordinator, backend | Setup Laravel, autentikasi, CRUD toko | 0, 1, 4 (API), 5, 7 |
| **Asmara Mawaddah** | Frontend utama, modul pesanan | Rencana modul pesanan | 2, 3 |
| **Elsa Yulianti** | Backend makanan dan pembayaran | CRUD makanan, katalog, filter | 4 (kategori), 6, 8 |

Asmara memegang dua bagian besar, yaitu frontend dan pesanan. Karena itu pembayaran dan harga diskon diberikan kepada Elsa.

---

## 2. Backend dan frontend per modul

**Backend** adalah bagian yang bekerja di server: database, aturan, hak akses, dan perhitungan. Letaknya di `app/`, `database/`, `routes/`, dan `config/`.

**Frontend** adalah bagian yang dilihat pengguna: warna, layout, halaman, dan interaksi. Letaknya di `resources/` dan `public/images/`.

| Modul | Backend | Frontend |
|---|---|---|
| Autentikasi (masuk, daftar, peran) | Friza | Asmara |
| Toko | Friza | Asmara |
| Mitra toko (admin) | Friza | Friza |
| API | Friza | tidak ada |
| Makanan dan katalog | Elsa | Asmara |
| Kategori | Elsa | Elsa |
| Harga diskon | Elsa | Elsa |
| Pembayaran | Elsa | Elsa |
| Pesanan dan dashboard | Asmara | Asmara |
| Homepage, tema, layout, komponen, foto | Asmara | Asmara |

**Ringkasnya:** tampilan utama dan semua halaman umum adalah bagian Asmara. Halaman kelola yang kecil (mitra, kategori, pembayaran) dikerjakan pemilik modulnya dengan komponen buatan Asmara, supaya tidak saling menunggu.

---

## 3. Urutan pengerjaan

**Ya, Friza harus selesai lebih dulu.** Friza mengerjakan Langkah 0 dan 1, lalu Asmara mengerjakan Langkah 2. Setelah itu berlanjut sesuai nomor.

```
Langkah 0  Friza    push semua branch
    |
Langkah 1  Friza    perbaikan dasar
    |
Langkah 2  Asmara   tampilan utama
    |
Langkah 3  Asmara   pesanan dan dashboard
    |
Langkah 4  Elsa + Friza   kategori dan API
    |
Langkah 5  Friza    dokumentasi
    |
Langkah 6  Elsa     pembayaran
    |
Langkah 7  Friza    mitra toko
    |
Langkah 8  Elsa     harga diskon
    |
Langkah 9  Semua    pengujian dan presentasi
```

| Langkah | Branch | Pengerja | Jenis | Boleh digabung setelah | Pemeriksa |
|---|---|---|---|---|---|
| 0 | - | Friza | Persiapan | - | - |
| 1 | `feature/perbaikan-dasar` | Friza | Backend | Langkah 0 | Elsa |
| 2 | `feature/modul-frontend` | Asmara | Frontend | Friza selesai menggabungkan Langkah 1 | Friza |
| 3 | `feature/modul-pesanan` | Asmara | Backend + frontend | Langkah 2 digabung | Elsa |
| 4 | `feature/kategori-dan-api` | Elsa (kategori) dan Friza (API) | Backend + frontend | Langkah 3 digabung | Asmara |
| 5 | `feature/dokumentasi` | Friza | Dokumen | Langkah 4 digabung | Asmara |
| 6 | `feature/pembayaran` | Elsa | Backend + frontend | Langkah 5 digabung | Friza |
| 7 | `feature/mitra-toko` | Friza | Backend + frontend | Langkah 6 digabung | Asmara |
| 8 | `feature/harga-diskon` | Elsa | Backend + frontend | Langkah 7 digabung | Asmara |
| 9 | `main` | Semua | Pengujian | Langkah 8 digabung | Semua |

### Apa yang boleh bersamaan?

| Kegiatan | Harus menunggu? |
|---|---|
| Membaca kode, menjalankan, dan menguji branch sendiri | **Tidak.** Semua boleh mulai begitu Friza selesai Langkah 0 |
| Menggabungkan ke `main` | **Ya.** Harus urut dari 1 sampai 8 |

Branch-nya bertumpuk: branch Langkah 3 sudah berisi Langkah 1 dan 2. Itu sebabnya boleh diuji bersamaan, tetapi harus digabung berurutan.

---

## 4. Langkah 0: persiapan

### 0.1 Semua anggota: pasang alat

PHP 8.3 ke atas, Composer, Node.js 22 ke atas, dan Git. Periksa dengan:

```bash
php -v
composer -V
node -v
git --version
```

Di Windows, jalankan semua perintah di dokumen ini lewat **Git Bash**. Pastikan juga ekstensi `pdo_sqlite`, `fileinfo`, dan `gd` aktif di `php.ini`.

### 0.2 Friza: masukkan branch ke GitHub

Taruh `kantinhemat-branch-baru.bundle` di sebelah folder proyek, bukan di dalamnya. Lalu dari dalam folder proyek:

```bash
git status                 # harus bersih, commit dulu bila ada perubahan
git checkout main
git pull origin main
git fetch ../kantinhemat-branch-baru.bundle "refs/heads/feature/*:refs/heads/feature/*"
git push origin feature/perbaikan-dasar feature/modul-frontend feature/modul-pesanan feature/kategori-dan-api feature/dokumentasi feature/pembayaran feature/mitra-toko feature/harga-diskon
```

Buka GitHub dan pastikan 8 branch baru muncul. Isi `main` belum berubah.

### 0.3 Asmara dan Elsa: ambil proyek

```bash
git clone https://github.com/frizarefliana/kantin-hemat.git
cd kantin-hemat
```

Bila sudah punya foldernya, cukup `git fetch origin`.

### 0.4 Semua anggota: siapkan `.env` dan database

Lakukan sekali saja, setelah `git checkout feature/perbaikan-dasar`:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan storage:link
```

Bila sudah punya `.env` lama, jangan ditimpa. Cukup pastikan ada `APP_LOCALE=id` dan `APP_TIMEZONE=Asia/Jakarta`.

**Langkah 0 selesai bila** 8 branch terlihat di GitHub dan ketiga anggota punya proyek di laptop.

---

## 5. Langkah 1 sampai 8

Setiap langkah memakai pola yang sama: **A** ambil branch, **B** pelajari file, **C** periksa hasil, **D** perbaiki bila perlu, **E** gabungkan.

Akun untuk mencoba, kata sandi semuanya `password123`:

| Peran | Email | Ada sejak |
|---|---|---|
| Mahasiswa | `mahasiswa@kantinhemat.test` | Langkah 1 |
| Penjual | `penjual1@kantinhemat.test` sampai `penjual3@` | Langkah 1 |
| Admin dan `penjual4@` | `admin@kantinhemat.test` | Langkah 7 |

Makanan contoh hanya bisa dipesan sampai batas jamnya, yaitu 20.30 sampai 21.30. Untuk mencoba lebih malam, ubah batas jamnya lewat akun penjual.

### Langkah 1: Perbaikan dasar

| | |
|---|---|
| Pengerja | **Friza** |
| Menunggu | Langkah 0 |
| Backend | Seeder, pencarian, detail toko, zona waktu, pesan error bahasa Indonesia |
| Frontend | Hanya penyesuaian kecil di halaman lama |

Memperbaiki bug hasil audit dan menyiapkan data contoh. Semua langkah lain memakai data ini, jadi langkah ini digabung paling awal.

**A. Ambil dan jalankan**

```bash
git fetch origin
git checkout feature/perbaikan-dasar
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

`migrate:fresh` menghapus data lokal di laptop, lalu mengisinya lagi dengan data contoh. Buka http://localhost:8000.

**B. Pelajari file ini, berurutan**

| No | File | Jenis | Bagian |
|---|---|---|---|
| 1.1 | `.env.example` | Konfigurasi | Backend |
| 1.2 | `config/app.php` | Konfigurasi | Backend |
| 1.3 | `app/Models/Makanan.php` | Model | Backend |
| 1.4 | `app/Models/Toko.php` | Model | Backend |
| 1.5 | `app/Http/Controllers/Controller.php` | Controller | Backend |
| 1.6 | `app/Http/Controllers/MakananController.php` | Controller | Backend |
| 1.7 | `app/Http/Controllers/TokoController.php` | Controller | Backend |
| 1.8 | `database/seeders/DatabaseSeeder.php` | Seeder | Backend |
| 1.9 | `database/seeders/DemoSeeder.php` | Seeder (baru) | Backend |
| 1.10 | `lang/id/auth.php` | Bahasa (baru) | Backend |
| 1.11 | `lang/id/validation.php` | Bahasa (baru) | Backend |
| 1.12 | `resources/views/makanan/form.blade.php` | Halaman | Frontend |
| 1.13 | `resources/views/makanan/index.blade.php` | Halaman | Frontend |
| 1.14 | `resources/views/makanan/mine.blade.php` | Halaman | Frontend |
| 1.15 | `resources/views/makanan/show.blade.php` | Halaman | Frontend |
| 1.16 | `resources/views/toko/index.blade.php` | Halaman | Frontend |
| 1.17 | `resources/views/toko/show.blade.php` | Halaman | Frontend |
| 1.18 | `tests/Feature/PerbaikanDasarTest.php` | Test (baru) | Test |

Kodenya ada di [Kode Langkah 1](#kode-langkah-1-perbaikan-dasar).

**C. Periksa hasilnya**

| Lakukan | Hasil yang benar |
|---|---|
| Buka `/makanan` | Muncul makanan contoh. Fotonya belum tampil karena file foto baru masuk di Langkah 2 |
| Buka `/toko`, pilih satu toko | Makanan milik toko itu tampil |
| Buka `/makanan?q[]=a` | Halaman terbuka, tidak error 500 |
| Login salah sekali | Pesan error berbahasa Indonesia |
| Jalankan `php artisan test` | 9 test lulus |

**D. Bila ada yang diperbaiki**

```bash
git add nama-file-yang-diubah
git commit -m "fix: jelaskan perbaikannya"
```

**E. Gabungkan ke `main`**

```bash
git fetch origin
git merge origin/main
php artisan test
git push origin feature/perbaikan-dasar
```

1. Di GitHub, buat Pull Request dari `feature/perbaikan-dasar` ke `main`.
2. Minta **Elsa** memeriksa.
3. Klik **Create a merge commit**. Jangan pilih Squash, karena branch berikutnya bertumpuk di atas branch ini.

**Harus bisa dijelaskan saat presentasi:** Kenapa kategori dulu kosong pada instalasi baru, dan apa fungsi seeder.

**Selesai bila** test lulus dan Pull Request sudah digabung. Kabari **Asmara** untuk mulai menggabungkan Langkah 2.

### Langkah 2: Tampilan utama

| | |
|---|---|
| Pengerja | **Asmara** |
| Menunggu | Friza selesai menggabungkan Langkah 1 |
| Backend | `HomeController` untuk mengambil data homepage |
| Frontend | Tema, layout, menu samping, footer, homepage, katalog, detail, toko, masuk, daftar, halaman kelola, dan foto |

Membuat seluruh tampilan mengikuti referensi Wix. Komponen di langkah ini dipakai semua modul berikutnya.

**A. Ambil dan jalankan**

```bash
git fetch origin
git checkout feature/modul-frontend
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

`migrate:fresh` menghapus data lokal di laptop, lalu mengisinya lagi dengan data contoh. Buka http://localhost:8000.

**B. Pelajari file ini, berurutan**

| No | File | Jenis | Bagian |
|---|---|---|---|
| 2.1 | `config/galeri.php` | Konfigurasi (baru) | Backend |
| 2.2 | `package.json` | Konfigurasi | Backend |
| 2.3 | `vite.config.js` | Konfigurasi | Backend |
| 2.4 | `app/Providers/AppServiceProvider.php` | Provider | Backend |
| 2.5 | `app/Http/Controllers/HomeController.php` | Controller (baru) | Backend |
| 2.6 | `app/Http/Controllers/MakananController.php` | Controller | Backend |
| 2.7 | `routes/web.php` | Route | Backend |
| 2.8 | `resources/css/app.css` | CSS | Frontend |
| 2.9 | `resources/js/app.js` | JavaScript | Frontend |
| 2.10 | `resources/views/layouts/akun.blade.php` | Layout (baru) | Frontend |
| 2.11 | `resources/views/layouts/app.blade.php` | Layout | Frontend |
| 2.12 | `resources/views/layouts/footer.blade.php` | Layout (baru) | Frontend |
| 2.13 | `resources/views/components/dua-panel.blade.php` | Komponen (baru) | Frontend |
| 2.14 | `resources/views/components/galat.blade.php` | Komponen (baru) | Frontend |
| 2.15 | `resources/views/components/kartu-makanan.blade.php` | Komponen (baru) | Frontend |
| 2.16 | `resources/views/components/kelola.blade.php` | Komponen (baru) | Frontend |
| 2.17 | `resources/views/components/konfirmasi.blade.php` | Komponen (baru) | Frontend |
| 2.18 | `resources/views/components/paginasi.blade.php` | Komponen (baru) | Frontend |
| 2.19 | `resources/views/auth/login.blade.php` | Halaman | Frontend |
| 2.20 | `resources/views/auth/register.blade.php` | Halaman | Frontend |
| 2.21 | `resources/views/home.blade.php` | Halaman (baru) | Frontend |
| 2.22 | `resources/views/makanan/form.blade.php` | Halaman | Frontend |
| 2.23 | `resources/views/makanan/index.blade.php` | Halaman | Frontend |
| 2.24 | `resources/views/makanan/mine.blade.php` | Halaman | Frontend |
| 2.25 | `resources/views/makanan/show.blade.php` | Halaman | Frontend |
| 2.26 | `resources/views/toko/form.blade.php` | Halaman | Frontend |
| 2.27 | `resources/views/toko/index.blade.php` | Halaman | Frontend |
| 2.28 | `resources/views/toko/show.blade.php` | Halaman | Frontend |
| 2.29 | `tests/Feature/TampilanTest.php` | Test (baru) | Test |

Ditambah foto di `public/images/`: `hero/`, `foods/`, `gallery/`, dan `original/`.

Kodenya ada di [Kode Langkah 2](#kode-langkah-2-tampilan-utama).

**C. Periksa hasilnya**

| Lakukan | Hasil yang benar |
|---|---|
| Buka `/` di laptop | Hero, unggulan, kategori, cara pesan, dan galeri tampil dengan foto |
| Buka `/` di HP | Tidak bisa digeser ke samping, menu terbuka dari tombol dua garis |
| Klik panah galeri | Foto bergeser |
| Masuk sebagai penjual, buka `/makanan-saya` | Daftar makanan tampil dengan tombol Ubah dan Hapus |
| Jalankan `php artisan test` | 13 test lulus |

**D. Bila ada yang diperbaiki**

```bash
git add nama-file-yang-diubah
git commit -m "fix: jelaskan perbaikannya"
```

**E. Gabungkan ke `main`**

```bash
git fetch origin
git merge origin/main
php artisan test
git push origin feature/modul-frontend
```

1. Di GitHub, buat Pull Request dari `feature/modul-frontend` ke `main`.
2. Minta **Friza** memeriksa.
3. Klik **Create a merge commit**. Jangan pilih Squash, karena branch berikutnya bertumpuk di atas branch ini.

**Harus bisa dijelaskan saat presentasi:** Warna dan font dari referensi Wix, serta komponen `kartu-makanan` yang dipakai ulang di banyak halaman.

**Selesai bila** test lulus dan Pull Request sudah digabung. Kabari **Asmara** untuk mulai menggabungkan Langkah 3.

### Langkah 3: Pesanan dan dashboard

| | |
|---|---|
| Pengerja | **Asmara** |
| Menunggu | Langkah 2 digabung |
| Backend | Tabel `pesanans`, model, `LayananPesanan`, controller, hak akses |
| Frontend | Form pesan, riwayat, pesanan masuk, dashboard mahasiswa dan penjual |

Fungsi inti website: memesan, mengurangi stok, mengubah status, membatalkan, dan riwayat.

**A. Ambil dan jalankan**

```bash
git fetch origin
git checkout feature/modul-pesanan
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

`migrate:fresh` menghapus data lokal di laptop, lalu mengisinya lagi dengan data contoh. Buka http://localhost:8000.

**B. Pelajari file ini, berurutan**

| No | File | Jenis | Bagian |
|---|---|---|---|
| 3.1 | `config/database.php` | Konfigurasi | Backend |
| 3.2 | `database/migrations/2026_12_24_000000_create_pesanans_table.php` | Migration (baru) | Backend |
| 3.3 | `app/Enums/StatusPesanan.php` | Enum (baru) | Backend |
| 3.4 | `app/Models/Makanan.php` | Model | Backend |
| 3.5 | `app/Models/Pesanan.php` | Model (baru) | Backend |
| 3.6 | `app/Models/User.php` | Model | Backend |
| 3.7 | `app/Services/LayananPesanan.php` | Service (baru) | Backend |
| 3.8 | `app/Http/Controllers/AuthController.php` | Controller | Backend |
| 3.9 | `app/Http/Controllers/DasborController.php` | Controller (baru) | Backend |
| 3.10 | `app/Http/Controllers/MakananController.php` | Controller | Backend |
| 3.11 | `app/Http/Controllers/PesananController.php` | Controller (baru) | Backend |
| 3.12 | `app/Http/Controllers/PesananMasukController.php` | Controller (baru) | Backend |
| 3.13 | `app/Http/Controllers/TokoController.php` | Controller | Backend |
| 3.14 | `routes/web.php` | Route | Backend |
| 3.15 | `resources/views/layouts/akun.blade.php` | Layout | Frontend |
| 3.16 | `resources/views/components/kelola.blade.php` | Komponen | Frontend |
| 3.17 | `resources/views/components/status.blade.php` | Komponen (baru) | Frontend |
| 3.18 | `resources/views/dasbor/mahasiswa.blade.php` | Halaman (baru) | Frontend |
| 3.19 | `resources/views/dasbor/penjual.blade.php` | Halaman (baru) | Frontend |
| 3.20 | `resources/views/pesanan/_aksi.blade.php` | Halaman (baru) | Frontend |
| 3.21 | `resources/views/pesanan/_baris-masuk.blade.php` | Halaman (baru) | Frontend |
| 3.22 | `resources/views/pesanan/_baris.blade.php` | Halaman (baru) | Frontend |
| 3.23 | `resources/views/pesanan/_rincian.blade.php` | Halaman (baru) | Frontend |
| 3.24 | `resources/views/pesanan/form.blade.php` | Halaman (baru) | Frontend |
| 3.25 | `resources/views/pesanan/index.blade.php` | Halaman (baru) | Frontend |
| 3.26 | `resources/views/pesanan/masuk-show.blade.php` | Halaman (baru) | Frontend |
| 3.27 | `resources/views/pesanan/masuk.blade.php` | Halaman (baru) | Frontend |
| 3.28 | `resources/views/pesanan/show.blade.php` | Halaman (baru) | Frontend |
| 3.29 | `tests/Feature/PesananTest.php` | Test (baru) | Test |

Kodenya ada di [Kode Langkah 3](#kode-langkah-3-pesanan-dan-dashboard).

**C. Periksa hasilnya**

| Lakukan | Hasil yang benar |
|---|---|
| Mahasiswa memesan 2 porsi | Pesanan berstatus Menunggu dan stok berkurang 2 |
| Mahasiswa membatalkan | Status Dibatalkan, stok kembali 2, pesanan tetap ada di riwayat |
| Penjual menekan Siap diambil | Status di halaman mahasiswa berubah setelah dimuat ulang |
| Mahasiswa membuka `/pesanan-masuk` | Ditolak (403) |
| Jalankan `php artisan test` | 24 test lulus |

**D. Bila ada yang diperbaiki**

```bash
git add nama-file-yang-diubah
git commit -m "fix: jelaskan perbaikannya"
```

**E. Gabungkan ke `main`**

```bash
git fetch origin
git merge origin/main
php artisan test
git push origin feature/modul-pesanan
```

1. Di GitHub, buat Pull Request dari `feature/modul-pesanan` ke `main`.
2. Minta **Elsa** memeriksa.
3. Klik **Create a merge commit**. Jangan pilih Squash, karena branch berikutnya bertumpuk di atas branch ini.

**Harus bisa dijelaskan saat presentasi:** Transaction, penguncian baris, kenapa harga disimpan di pesanan, dan cara mencegah stok negatif.

**Selesai bila** test lulus dan Pull Request sudah digabung. Kabari **Elsa (kategori) dan Friza (API)** untuk mulai menggabungkan Langkah 4.

### Langkah 4: Kategori dan API

| | |
|---|---|
| Pengerja | **Elsa (kategori) dan Friza (API)** |
| Menunggu | Langkah 3 digabung |
| Backend | Elsa: `KategoriController`. Friza: `KatalogController`, `MakananResource`, `routes/api.php`, `bootstrap/app.php` |
| Frontend | Elsa: halaman `kategori/index` |

Melengkapi CRUD kategori dan menyediakan API katalog dalam bentuk JSON.

**A. Ambil dan jalankan**

```bash
git fetch origin
git checkout feature/kategori-dan-api
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

`migrate:fresh` menghapus data lokal di laptop, lalu mengisinya lagi dengan data contoh. Buka http://localhost:8000.

**B. Pelajari file ini, berurutan**

| No | File | Jenis | Bagian |
|---|---|---|---|
| 4.1 | `bootstrap/app.php` | Konfigurasi | Backend |
| 4.2 | `app/Http/Resources/MakananResource.php` | Resource API (baru) | Backend |
| 4.3 | `app/Http/Controllers/Api/KatalogController.php` | Controller (baru) | Backend |
| 4.4 | `app/Http/Controllers/KategoriController.php` | Controller (baru) | Backend |
| 4.5 | `routes/api.php` | Route (baru) | Backend |
| 4.6 | `routes/web.php` | Route | Backend |
| 4.7 | `resources/views/components/kelola.blade.php` | Komponen | Frontend |
| 4.8 | `resources/views/kategori/index.blade.php` | Halaman (baru) | Frontend |
| 4.9 | `tests/Feature/KategoriDanApiTest.php` | Test (baru) | Test |

Kodenya ada di [Kode Langkah 4](#kode-langkah-4-kategori-dan-api).

**C. Periksa hasilnya**

| Lakukan | Hasil yang benar |
|---|---|
| Elsa: tambah kategori "Salad" di `/kategori` | Kategori muncul di daftar |
| Elsa: lihat kategori "Makanan Berat" | Tidak bisa diubah karena dipakai toko lain |
| Friza: buka `/api/makanan` | Tampil JSON dengan `success: true` |
| Friza: buka `/api/makanan/99999` | JSON dengan pesan "Data tidak ditemukan." |
| Jalankan `php artisan test` | 30 test lulus |

**D. Bila ada yang diperbaiki**

```bash
git add nama-file-yang-diubah
git commit -m "fix: jelaskan perbaikannya"
```

**E. Gabungkan ke `main`**

```bash
git fetch origin
git merge origin/main
php artisan test
git push origin feature/kategori-dan-api
```

1. Di GitHub, buat Pull Request dari `feature/kategori-dan-api` ke `main`.
2. Minta **Asmara** memeriksa.
3. Klik **Create a merge commit**. Jangan pilih Squash, karena branch berikutnya bertumpuk di atas branch ini.

**Harus bisa dijelaskan saat presentasi:** Elsa: kenapa kategori yang masih dipakai dilindungi. Friza: apa itu API dan bentuk jawabannya.

**Selesai bila** test lulus dan Pull Request sudah digabung. Kabari **Friza** untuk mulai menggabungkan Langkah 5.

### Langkah 5: Dokumentasi

| | |
|---|---|
| Pengerja | **Friza** |
| Menunggu | Langkah 4 digabung |
| Backend | - |
| Frontend | - |

README dan dokumen proyek supaya siapa pun bisa memasang website dari nol.

**A. Ambil dan jalankan**

```bash
git fetch origin
git checkout feature/dokumentasi
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

`migrate:fresh` menghapus data lokal di laptop, lalu mengisinya lagi dengan data contoh. Buka http://localhost:8000.

**B. Pelajari file ini, berurutan**

`README.md` dan semua file di `docs/`.

**C. Periksa hasilnya**

| Lakukan | Hasil yang benar |
|---|---|
| Ikuti README di folder baru | Website terpasang tanpa langkah tambahan |
| Jalankan `php artisan test` | 30 test lulus |

**D. Bila ada yang diperbaiki**

```bash
git add nama-file-yang-diubah
git commit -m "fix: jelaskan perbaikannya"
```

**E. Gabungkan ke `main`**

```bash
git fetch origin
git merge origin/main
php artisan test
git push origin feature/dokumentasi
```

1. Di GitHub, buat Pull Request dari `feature/dokumentasi` ke `main`.
2. Minta **Asmara** memeriksa.
3. Klik **Create a merge commit**. Jangan pilih Squash, karena branch berikutnya bertumpuk di atas branch ini.

**Harus bisa dijelaskan saat presentasi:** Cara memasang proyek dari nol.

**Selesai bila** test lulus dan Pull Request sudah digabung. Kabari **Elsa** untuk mulai menggabungkan Langkah 6.

### Langkah 6: Pembayaran tunai dan QRIS

| | |
|---|---|
| Pengerja | **Elsa** |
| Menunggu | Langkah 5 digabung |
| Backend | Kolom pembayaran, `MetodeBayar`, aturan uang diterima dan kembalian, unggah QRIS toko |
| Frontend | Pilihan metode di form pesan, dialog Terima pembayaran, tampilan QR |

Pembayaran di kios dengan tunai atau QRIS. Penjual harus mencatat pembayaran sebelum pesanan bisa selesai.

**A. Ambil dan jalankan**

```bash
git fetch origin
git checkout feature/pembayaran
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

`migrate:fresh` menghapus data lokal di laptop, lalu mengisinya lagi dengan data contoh. Buka http://localhost:8000.

**B. Pelajari file ini, berurutan**

| No | File | Jenis | Bagian |
|---|---|---|---|
| 6.1 | `package.json` | Konfigurasi | Backend |
| 6.2 | `database/migrations/2026_12_24_100000_add_pembayaran_to_pesanans_and_tokos.php` | Migration (baru) | Backend |
| 6.3 | `app/Enums/MetodeBayar.php` | Enum (baru) | Backend |
| 6.4 | `app/Models/Pesanan.php` | Model | Backend |
| 6.5 | `app/Models/Toko.php` | Model | Backend |
| 6.6 | `app/Services/LayananPesanan.php` | Service | Backend |
| 6.7 | `app/Http/Controllers/DasborController.php` | Controller | Backend |
| 6.8 | `app/Http/Controllers/PesananController.php` | Controller | Backend |
| 6.9 | `app/Http/Controllers/PesananMasukController.php` | Controller | Backend |
| 6.10 | `app/Http/Controllers/TokoController.php` | Controller | Backend |
| 6.11 | `lang/id/validation.php` | Bahasa | Backend |
| 6.12 | `resources/js/app.js` | JavaScript | Frontend |
| 6.13 | `resources/views/components/qris.blade.php` | Komponen (baru) | Frontend |
| 6.14 | `resources/views/dasbor/penjual.blade.php` | Halaman | Frontend |
| 6.15 | `resources/views/home.blade.php` | Halaman | Frontend |
| 6.16 | `resources/views/pesanan/_aksi.blade.php` | Halaman | Frontend |
| 6.17 | `resources/views/pesanan/_rincian.blade.php` | Halaman | Frontend |
| 6.18 | `resources/views/pesanan/form.blade.php` | Halaman | Frontend |
| 6.19 | `resources/views/pesanan/masuk-show.blade.php` | Halaman | Frontend |
| 6.20 | `resources/views/pesanan/masuk.blade.php` | Halaman | Frontend |
| 6.21 | `resources/views/pesanan/show.blade.php` | Halaman | Frontend |
| 6.22 | `resources/views/toko/form.blade.php` | Halaman | Frontend |
| 6.23 | `tests/Feature/PembayaranTest.php` | Test (baru) | Test |
| 6.24 | `tests/Feature/PesananTest.php` | Test | Test |

Kodenya ada di [Kode Langkah 6](#kode-langkah-6-pembayaran-tunai-dan-qris).

**C. Periksa hasilnya**

| Lakukan | Hasil yang benar |
|---|---|
| Selesaikan pesanan Rp13.000 dengan uang Rp20.000 | Kembalian Rp7.000 dan status Selesai |
| Isi uang kurang dari total | Ditolak |
| Pesan dengan QRIS, lalu penjual menekan Siap diambil | QR contoh tampil di halaman mahasiswa |
| Unggah gambar di Toko saya, bagian QRIS | Gambar itu menggantikan QR contoh |
| Jalankan `php artisan test` | 35 test lulus |

**D. Bila ada yang diperbaiki**

```bash
git add nama-file-yang-diubah
git commit -m "fix: jelaskan perbaikannya"
```

**E. Gabungkan ke `main`**

```bash
git fetch origin
git merge origin/main
php artisan test
git push origin feature/pembayaran
```

1. Di GitHub, buat Pull Request dari `feature/pembayaran` ke `main`.
2. Minta **Friza** memeriksa.
3. Klik **Create a merge commit**. Jangan pilih Squash, karena branch berikutnya bertumpuk di atas branch ini.

**Harus bisa dijelaskan saat presentasi:** Kenapa pembayaran tunai tetap dicatat di web, dan kenapa QR bawaan hanya contoh.

**Selesai bila** test lulus dan Pull Request sudah digabung. Kabari **Friza** untuk mulai menggabungkan Langkah 7.

### Langkah 7: Mitra toko

| | |
|---|---|
| Pengerja | **Friza** |
| Menunggu | Langkah 6 digabung |
| Backend | `MitraController`, peran admin, 4 toko contoh |
| Frontend | Halaman daftar dan form mitra |

CRUD toko untuk tim. Admin menambah toko beserta akun penjualnya. Data contoh menjadi 4 toko.

**A. Ambil dan jalankan**

```bash
git fetch origin
git checkout feature/mitra-toko
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

`migrate:fresh` menghapus data lokal di laptop, lalu mengisinya lagi dengan data contoh. Buka http://localhost:8000.

**B. Pelajari file ini, berurutan**

| No | File | Jenis | Bagian |
|---|---|---|---|
| 7.1 | `app/Http/Controllers/AuthController.php` | Controller | Backend |
| 7.2 | `app/Http/Controllers/MitraController.php` | Controller (baru) | Backend |
| 7.3 | `routes/web.php` | Route | Backend |
| 7.4 | `database/seeders/DemoSeeder.php` | Seeder | Backend |
| 7.5 | `resources/views/layouts/akun.blade.php` | Layout | Frontend |
| 7.6 | `resources/views/mitra/form.blade.php` | Halaman (baru) | Frontend |
| 7.7 | `resources/views/mitra/index.blade.php` | Halaman (baru) | Frontend |
| 7.8 | `tests/Feature/MitraTest.php` | Test (baru) | Test |
| 7.9 | `tests/Feature/PerbaikanDasarTest.php` | Test | Test |

Kodenya ada di [Kode Langkah 7](#kode-langkah-7-mitra-toko).

**C. Periksa hasilnya**

| Lakukan | Hasil yang benar |
|---|---|
| Masuk sebagai admin, tambah satu mitra | Toko baru muncul di `/toko` |
| Masuk dengan akun penjual baru itu | Terbuka dasbor tokonya |
| Nonaktifkan, lalu aktifkan lagi | Toko hilang dari `/toko`, lalu muncul kembali |
| Buka `/mitra` sebagai penjual | Ditolak (403) |
| Jalankan `php artisan test` | 38 test lulus |

**D. Bila ada yang diperbaiki**

```bash
git add nama-file-yang-diubah
git commit -m "fix: jelaskan perbaikannya"
```

**E. Gabungkan ke `main`**

```bash
git fetch origin
git merge origin/main
php artisan test
git push origin feature/mitra-toko
```

1. Di GitHub, buat Pull Request dari `feature/mitra-toko` ke `main`.
2. Minta **Asmara** memeriksa.
3. Klik **Create a merge commit**. Jangan pilih Squash, karena branch berikutnya bertumpuk di atas branch ini.

**Harus bisa dijelaskan saat presentasi:** CRUD toko, perbedaan peran admin dan penjual, dan soft delete.

**Selesai bila** test lulus dan Pull Request sudah digabung. Kabari **Elsa** untuk mulai menggabungkan Langkah 8.

### Langkah 8: Harga diskon

| | |
|---|---|
| Pengerja | **Elsa** |
| Menunggu | Langkah 7 digabung |
| Backend | Perhitungan persen diskon di `Makanan.php` |
| Frontend | Label harga: harga asli dicoret, harga diskon merah, persen hemat |

Menonjolkan harga diskon, yaitu inti KantinHemat, dan menyesuaikan teks homepage dengan masalah yang diangkat.

**A. Ambil dan jalankan**

```bash
git fetch origin
git checkout feature/harga-diskon
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

`migrate:fresh` menghapus data lokal di laptop, lalu mengisinya lagi dengan data contoh. Buka http://localhost:8000.

**B. Pelajari file ini, berurutan**

| No | File | Jenis | Bagian |
|---|---|---|---|
| 8.1 | `app/Models/Makanan.php` | Model | Backend |
| 8.2 | `resources/css/app.css` | CSS | Frontend |
| 8.3 | `resources/views/layouts/app.blade.php` | Layout | Frontend |
| 8.4 | `resources/views/layouts/footer.blade.php` | Layout | Frontend |
| 8.5 | `resources/views/components/harga.blade.php` | Komponen (baru) | Frontend |
| 8.6 | `resources/views/components/kartu-makanan.blade.php` | Komponen | Frontend |
| 8.7 | `resources/views/home.blade.php` | Halaman | Frontend |
| 8.8 | `resources/views/makanan/index.blade.php` | Halaman | Frontend |
| 8.9 | `resources/views/makanan/mine.blade.php` | Halaman | Frontend |
| 8.10 | `resources/views/makanan/show.blade.php` | Halaman | Frontend |
| 8.11 | `tests/Feature/TampilanTest.php` | Test | Test |

Kodenya ada di [Kode Langkah 8](#kode-langkah-8-harga-diskon).

**C. Periksa hasilnya**

| Lakukan | Hasil yang benar |
|---|---|
| Buka `/makanan` | Tiap makanan menampilkan harga asli dicoret, harga merah, dan persen hemat |
| Samakan harga diskon dengan harga asli | Tidak ada harga yang dicoret |
| Jalankan `php artisan test` | 39 test lulus |

**D. Bila ada yang diperbaiki**

```bash
git add nama-file-yang-diubah
git commit -m "fix: jelaskan perbaikannya"
```

**E. Gabungkan ke `main`**

```bash
git fetch origin
git merge origin/main
php artisan test
git push origin feature/harga-diskon
```

1. Di GitHub, buat Pull Request dari `feature/harga-diskon` ke `main`.
2. Minta **Asmara** memeriksa.
3. Klik **Create a merge commit**. Jangan pilih Squash, karena branch berikutnya bertumpuk di atas branch ini.

**Harus bisa dijelaskan saat presentasi:** Cara persen diskon dihitung dan masalah makanan terbuang yang diselesaikan.

**Selesai bila** test lulus dan Pull Request sudah digabung. Kabari semua anggota untuk mulai Langkah 9.

### Tambahan animasi dan tampilan

Animasi dan penyempurnaan tampilan ditambahkan setelah branch dibuat. Animasi Langkah 2 adalah bagian Asmara, dan animasi Langkah 8 bagian Elsa.

| Animasi | Langkah | Pengerja | Commit |
|---|---|---|---|
| Hero saat halaman dibuka, muncul saat digulir, mangkuk berputar | 2 | Asmara | feat: animasi saat halaman dibuka dan saat digulir |
| Stok menipis berdenyut, pita teks berjalan, perpindahan halaman halus | 2 | Asmara | feat: stok menipis berdenyut, pita teks berjalan, dan perpindahan halaman halus |
| Gradasi warna, color grading foto, huruf kecil diperbesar | 2 | Asmara | feat: gradasi warna, color grading foto, dan huruf kecil diperbesar |
| Font Keep on Truckin, gradasi latar, hero dengan makanan bertumpuk | 2 | Asmara | feat: font Keep on Truckin, gradasi latar, dan hero dengan makanan bertumpuk |
| Font judul Arsenica, judul tanpa gradasi | 2 | Asmara | Ganti font judul ke Arsenica, hapus gradasi pada teks judul |
| Coretan harga: garis tergambar, lalu harga diskon dan persen hemat muncul | 8 | Elsa | feat: animasi coretan harga |

**Font Arsenica Trial Extrabold** (Arsenica Family by Zetafonts, http://www.zetafonts.com/collection/6238) dipakai untuk judul dan logo. Lisensinya CC BY-NC: boleh untuk tugas kuliah asal Zetafonts disebut (kreditnya ada di footer), tetapi **file font tidak boleh disebarkan**. Karena itu `ArsenicaTrial-Extrabold.ttf` tidak masuk GitHub (diabaikan lewat `.gitignore`), dan **setiap anggota menyalinnya sendiri** ke `public/fonts/arsenica/`. Caranya ada di `public/fonts/arsenica/README.md`. Tanpa file itu website tetap jalan, dan judul memakai **Bagnard** (gratis, lisensi OFL). Versi Trial tidak punya angka, jadi angka dan harga selalu memakai Bagnard. Bila website dipakai untuk usaha atau diunggah ke internet, beli lisensi penuh dari Zetafonts. Judul hero dan judul di latar biru kini **warna polos**, tanpa gradasi.

Semua animasi otomatis mati bila HP atau laptop memakai pengaturan **kurangi gerakan**. Animasi Langkah 2 ada di dua file terpisah, `resources/css/animasi.css` dan `resources/js/animasi.js`, supaya mudah diubah atau dimatikan.

**Cara Asmara mengambil animasi Langkah 2** (dilakukan sebelum bagian E Langkah 2). Taruh `kantinhemat-animasi.bundle`, `kantinhemat-animasi-2.bundle`, `kantinhemat-tampilan.bundle`, `kantinhemat-hero-font.bundle`, dan `kantinhemat-font-arsenica.bundle` di folder di atas folder proyek, lalu:

```bash
git checkout feature/modul-frontend
git fetch ../kantinhemat-animasi.bundle animasi
git merge --ff-only FETCH_HEAD
git fetch ../kantinhemat-animasi-2.bundle animasi
git merge --ff-only FETCH_HEAD
git fetch ../kantinhemat-tampilan.bundle animasi
git merge --ff-only FETCH_HEAD
git fetch ../kantinhemat-hero-font.bundle animasi
git merge --ff-only FETCH_HEAD
git fetch ../kantinhemat-font-arsenica.bundle animasi
git merge --ff-only FETCH_HEAD
npm run build
git push origin feature/modul-frontend
```

Lalu salin `ArsenicaTrial-Extrabold.ttf` ke `public/fonts/arsenica/`. File ini tidak ikut ter-push.

**Animasi Langkah 8** sudah ada di `feature/harga-diskon` di GitHub, jadi Elsa tidak perlu langkah tambahan. Coretan harga baru bergerak setelah Elsa menjalankan `git merge origin/main` di bagian E Langkah 8, karena butuh file animasi dari Langkah 2.

**Periksa:**

| Lakukan | Hasil yang benar |
|---|---|
| Buka `/` dan gulir pelan | Judul, kartu, dan langkah muncul bergantian, dan mangkuk berputar |
| Lihat pita merah muda di bawah hero | Tulisannya berjalan, dan berhenti saat disentuh kursor |
| Buka makanan dengan stok 3 atau kurang | Tulisan sisa stok berdenyut |
| Klik dari katalog ke detail di Chrome | Halaman memudar halus |
| Lihat judul dan heading | Memakai Arsenica (serif tebal bergaya klasik) dengan warna polos, angka memakai Bagnard, dan teks panjang tetap Alegreya |
| Lihat hero | Judul besar diapit 5 makanan bertumpuk yang melayang pelan, dengan foto meja samar di belakangnya |
| Bandingkan dengan sebelumnya | Latar biru punya cahaya ungu, panel merah muda bergradasi, foto lebih hidup, dan tulisan kecil lebih besar |
| Langkah 8: buka detail makanan | Garis coret tergambar, lalu harga merah dan "Hemat" muncul |

#### Kode animasi Langkah 2

**`resources/css/animasi.css`** (file baru)

<details><summary>Lihat kode</summary>

````css
/*
 * Animasi KantinHemat
 * Dipisah dari app.css supaya mudah dimatikan: hapus file ini dan animasi.js dari vite.config.js
 * dan layouts/app.blade.php. Semua animasi mati bila pengguna memilih "kurangi gerakan".
 *
 * Isi: animasi hero, muncul saat digulir, stok menipis berdenyut,
 * pita teks berjalan, perpindahan halaman, dan mangkuk berputar.
 */

@media (prefers-reduced-motion: no-preference) {
    /* 1. Hero saat halaman dibuka */
    .judul-hero { animation: naik 1s cubic-bezier(.2, .7, .2, 1) both; }
    img[fetchpriority='high'] { animation: masuk-foto 1.3s .15s cubic-bezier(.2, .7, .2, 1) both; }
    .judul-hero ~ div .btn-miring { animation: tempel 1s .7s cubic-bezier(.3, 1.4, .5, 1) backwards; }

    /* 2. Muncul saat digulir. Kelas .anim dan .muncul dipasang oleh animasi.js */
    .anim-siap .anim {
        opacity: 0;
        translate: 0 2.5rem;
        transition: opacity .7s ease-out, translate .9s cubic-bezier(.2, .7, .2, 1);
        transition-delay: var(--tunda, 0ms);
    }
    .anim-siap .anim.muncul { opacity: 1; translate: 0 0; }

    /* Galeri masuk dari samping */
    .anim-siap .galeri .anim { translate: 3rem 0; }
    .anim-siap .galeri .anim.muncul { translate: 0 0; }

    /* Stok tinggal 3 atau kurang: berdenyut pelan supaya cepat terlihat */
    .stok-menipis { display: inline-block; animation: denyut 1.4s ease-in-out infinite; }

    /* Pita teks berjalan di homepage. Berhenti saat disentuh kursor. */
    .pita-isi { animation: jalan 32s linear infinite; }
    .pita:hover .pita-isi { animation-play-state: paused; }

    /* Perpindahan halaman memudar halus. Dinyalakan di <head> layouts/app.blade.php. */
    ::view-transition-old(root) { animation: .22s ease-in both pudar; }
    ::view-transition-new(root) { animation: .38s ease-out both muncul-halaman; }

    /* 3. Mangkuk ikut berputar pelan saat digulir, seperti makanan melayang di referensi Wix */
    img[src*='/hero/mangkuk'] { will-change: rotate, translate; }
}

/* Berlaku juga tanpa animasi */
.stok-menipis { font-weight: 700; }
.pita { overflow: hidden; }

@keyframes denyut {
    50% { scale: 1.1; opacity: .65; }
}

@keyframes jalan {
    to { translate: -50% 0; }
}

@keyframes pudar {
    to { opacity: 0; }
}

@keyframes muncul-halaman {
    from { opacity: 0; translate: 0 1rem; }
}

@keyframes naik {
    from { opacity: 0; translate: 0 3rem; }
}

@keyframes masuk-foto {
    from { opacity: 0; scale: .96; }
}

@keyframes tempel {
    from { opacity: 0; transform: rotate(-16deg) scale(.6); }
}
````

</details>

**`resources/js/animasi.js`** (file baru)

<details><summary>Lihat kode</summary>

````js
// Animasi saat digulir. Bila pengguna memilih "kurangi gerakan", tidak ada yang dijalankan.
const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!diam && 'IntersectionObserver' in window) {
    const target = document.querySelectorAll([
        'main .judul',
        'main .judul + p',
        'main .grid > a.group',
        '#cara-pesan li',
        '.galeri li',
        'footer .judul',
        'footer .judul + p',
    ].join(','));

    const amati = new IntersectionObserver((entri) => {
        // Elemen yang muncul bersamaan diberi jeda bergantian.
        entri.filter((e) => e.isIntersecting).forEach((e, i) => {
            e.target.style.setProperty('--tunda', `${Math.min(i, 5) * 90}ms`);
            e.target.classList.add('muncul');
            amati.unobserve(e.target);
        });
    }, { rootMargin: '0px 0px -8% 0px' });

    target.forEach((el) => {
        el.classList.add('anim');
        // Yang sudah terlihat saat halaman dibuka langsung tampil, supaya tidak berkedip.
        if (el.getBoundingClientRect().top < innerHeight) el.classList.add('muncul');
        else amati.observe(el);
    });

    document.documentElement.classList.add('anim-siap');

    // Mangkuk di homepage berputar dan bergeser pelan mengikuti gulir.
    const mangkuk = [...document.querySelectorAll('img[src*="/hero/mangkuk"]')];
    if (mangkuk.length) {
        let antre = false;
        const gerak = () => {
            antre = false;
            mangkuk.forEach((img, i) => {
                const r = img.getBoundingClientRect();
                const posisi = (r.top + r.height / 2) / innerHeight - 0.5;
                if (Math.abs(posisi) > 1.2) return;
                const arah = i % 2 ? -1 : 1;
                img.style.rotate = `${posisi * 50 * arah}deg`;
                img.style.translate = `0 ${posisi * -70}px`;
            });
        };
        addEventListener('scroll', () => {
            if (!antre) {
                antre = true;
                requestAnimationFrame(gerak);
            }
        }, { passive: true });
        gerak();
    }
}

// Kadang browser membatalkan efek pudar, misalnya saat halaman baru tampil sangat cepat.
// Halaman tetap berpindah biasa, jadi pembatalan itu tidak perlu dilaporkan sebagai error.
const abaikan = (e) => {
    const vt = e.viewTransition;
    if (!vt) return;
    [vt.ready, vt.finished, vt.updateCallbackDone].forEach((janji) => janji?.catch(() => {}));
};
addEventListener('pageswap', abaikan);
addEventListener('pagereveal', abaikan);
````

</details>

**`vite.config.js`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -6,5 +6,5 @@ export default defineConfig({
     plugins: [
         laravel({
-            input: ['resources/css/app.css', 'resources/js/app.js'],
+            input: ['resources/css/app.css', 'resources/css/animasi.css', 'resources/js/app.js', 'resources/js/animasi.js'],
             refresh: true,
         }),
````

</details>

**`resources/views/layouts/app.blade.php`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -9,5 +9,11 @@
     <title>@yield('title') | KantinHemat</title>
 
-    @vite(['resources/css/app.css', 'resources/js/app.js'])
+    @vite(['resources/css/app.css', 'resources/css/animasi.css', 'resources/js/app.js', 'resources/js/animasi.js'])
+
+    {{-- Perpindahan halaman memudar halus (Chrome dan Edge). Harus langsung di sini supaya selalu terbaca. --}}
+    <style>
+        @view-transition { navigation: auto; }
+        @media (prefers-reduced-motion: reduce) { @view-transition { navigation: none; } }
+    </style>
 </head>
````

</details>

**`resources/views/home.blade.php`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -22,4 +22,22 @@ class="potong aspect-4/5 w-full object-cover sm:aspect-video"
 </section>
 
+{{-- Teks berjalan --}}
+<div class="overflow-hidden pb-6 pt-20 sm:pt-24">
+<div class="pita -mx-[5%] -rotate-2 bg-pink py-3 text-navy" role="note" aria-label="Makanan layak konsumsi, harga diskon, ambil di tempat, kurangi makanan terbuang">
+    <div class="pita-isi flex w-max" aria-hidden="true">
+        @foreach (range(1, 2) as $salinan)
+            <p class="flex shrink-0 items-center">
+                @foreach (range(1, 2) as $ulang)
+                    @foreach (['Makanan layak konsumsi', 'Harga diskon', 'Ambil di tempat', 'Kurangi makanan terbuang'] as $kata)
+                        <span class="whitespace-nowrap px-6 font-script text-3xl tracking-normal sm:text-4xl">{{ $kata }}</span>
+                        <span class="text-xl">&#10022;</span>
+                    @endforeach
+                @endforeach
+            </p>
+        @endforeach
+    </div>
+</div>
+</div>
+
 {{-- 2. Tentang --}}
 <section class="relative overflow-x-clip px-5 py-36 sm:py-44">
````

</details>

**`resources/views/components/kartu-makanan.blade.php`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -31,5 +31,5 @@
     <p class="mt-1 text-base">
         @if ($makanan->stok > 0)
-            <span class="inline-block">Sisa {{ $makanan->stok }},</span>
+            <span @class(['inline-block', 'stok-menipis' => $makanan->stok <= 3])>Sisa {{ $makanan->stok }},</span>
             <span class="inline-block">ambil sebelum {{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</span>
         @else
````

</details>

**`resources/views/makanan/show.blade.php`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -47,5 +47,5 @@
 
             <dl class="mt-8 grid grid-cols-2 border-y border-navy py-5">
-                <div><dt class="text-base">Sisa stok</dt><dd class="text-2xl font-bold">{{ $makanan->stok > 0 ? $makanan->stok : 'Habis' }}</dd></div>
+                <div><dt class="text-base">Sisa stok</dt><dd @class(['text-2xl font-bold', 'stok-menipis' => $makanan->stok > 0 && $makanan->stok <= 3])>{{ $makanan->stok > 0 ? $makanan->stok : 'Habis' }}</dd></div>
                 <div><dt class="text-base">Ambil sebelum</dt><dd class="text-2xl font-bold">{{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</dd></div>
             </dl>
````

</details>


#### Kode gradasi warna dan ukuran huruf (Langkah 2)

**`resources/css/app.css`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -5,4 +5,11 @@
 @source '../../storage/framework/views/*.php';
 
+/* Ukuran huruf. Tulisan kecil sengaja dibuat sedikit lebih besar dari bawaan Tailwind supaya mudah dibaca di HP. */
+@theme {
+    --text-sm: 1rem;
+    --text-base: 1.125rem;
+    --text-lg: 1.25rem;
+}
+
 /* Warna diambil dari referensi Wix wh-1155 */
 @theme {
@@ -96,4 +103,69 @@ @layer components {
 }
 
+/*
+ * Gradasi warna dan color grading foto.
+ * Warnanya tetap dari referensi Wix, hanya diberi kedalaman.
+ */
+@layer components {
+    /* Latar biru tua dengan cahaya ungu lembut di beberapa titik */
+    body {
+        background-image:
+            radial-gradient(60rem 40rem at 10% 0%, rgb(66 45 214 / .55), transparent 70%),
+            radial-gradient(50rem 50rem at 100% 35%, rgb(52 32 190 / .4), transparent 70%),
+            radial-gradient(60rem 45rem at 0% 75%, rgb(66 45 214 / .35), transparent 70%);
+        background-color: var(--color-navy);
+    }
+
+    /* Panel merah muda: dari merah muda terang ke merah muda tua */
+    .bg-pink { background-image: linear-gradient(165deg, #ffe6e6 0%, var(--color-pink) 45%, #f8baba 100%); }
+    .bg-rose { background-image: linear-gradient(165deg, #f9c3c3, var(--color-rose)); }
+
+    /* Panel putih dengan sedikit rona merah muda di bawah */
+    [data-tone='light'].bg-white, [data-tone='light'] > .bg-white { background-image: linear-gradient(180deg, #fff 55%, #fff4f4); }
+
+    /* Judul hero bergradasi merah muda ke putih */
+    .judul-hero {
+        background-image: linear-gradient(180deg, #fff3f3 10%, var(--color-pink) 55%, #f39fa6 95%);
+        -webkit-background-clip: text;
+        background-clip: text;
+        color: transparent;
+    }
+
+    /* Judul di atas latar biru tua: putih ke merah muda */
+    .judul:not([data-tone='light'] .judul, footer .judul) {
+        background-image: linear-gradient(180deg, #fff, #ffd9d9);
+        -webkit-background-clip: text;
+        background-clip: text;
+        color: transparent;
+    }
+
+    /* Tombol biru bergradasi */
+    .btn { background-image: linear-gradient(135deg, #2a1cc4, var(--color-navy) 65%); }
+    .btn:hover { background-image: none; }
+    .btn-miring { box-shadow: 6px 6px 0 rgb(0 0 40 / .35); }
+    .btn-miring:hover { background-image: linear-gradient(135deg, #ffd6d6, var(--color-rose)); }
+
+    /* Color grading foto makanan: sedikit lebih hangat dan hidup, tanpa mengubah warna aslinya.
+       Gambar QRIS dikecualikan supaya tetap mudah dipindai. */
+    main img:is([src*='/images/'], [src*='/storage/']):not([src*='/qris/']),
+    .galeri img {
+        filter: saturate(1.12) contrast(1.05) brightness(1.02) sepia(.06);
+    }
+    /* Mangkuk melayang tetap memakai bayangan aslinya */
+    main img[src*='/hero/mangkuk'] {
+        filter: saturate(1.12) contrast(1.05) brightness(1.02) sepia(.06) drop-shadow(14px 14px 0 rgb(0 0 40 / .45));
+    }
+
+    /* Foto hero diberi bayangan gelap tipis di tepi bawah supaya tombol lebih menonjol */
+    .judul-hero ~ div::after {
+        content: '';
+        position: absolute;
+        inset: 0;
+        pointer-events: none;
+        background: linear-gradient(180deg, transparent 60%, rgb(17 9 131 / .35));
+        clip-path: polygon(1.75rem 0, 100% 0, 100% calc(100% - 1.75rem), calc(100% - 1.75rem) 100%, 0 100%, 0 1.75rem);
+    }
+}
+
 @keyframes geser { from { translate: 100% 0; } }
 @keyframes hilang { to { opacity: 0; visibility: hidden; } }
````

</details>

#### Kode font, gradasi latar, dan hero (Langkah 2)

File baru: `public/fonts/keep-on-truckin/KeeponTruckin.ttf`, PDF lisensinya, dan 5 potongan makanan `public/images/hero/melayang-*.webp` dari foto hero.

**`resources/css/app.css`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -5,4 +5,17 @@
 @source '../../storage/framework/views/*.php';
 
+/*
+ * Font judul: Keep on Truckin' FW (c) 2003 Brain Eaters Font Co./Brad O. Nelson.
+ * Gratis untuk proyek pribadi dan non-komersial, boleh disebarkan asal PDF Read Me ikut disertakan.
+ * File dan lisensinya ada di public/fonts/keep-on-truckin/. Jangan dipakai untuk usaha berbayar.
+ */
+@font-face {
+    font-family: 'Keep on Truckin';
+    src: url('/fonts/keep-on-truckin/KeeponTruckin.ttf') format('truetype');
+    font-weight: normal;
+    font-style: normal;
+    font-display: swap;
+}
+
 /* Ukuran huruf. Tulisan kecil sengaja dibuat sedikit lebih besar dari bawaan Tailwind supaya mudah dibaca di HP. */
 @theme {
@@ -22,4 +35,9 @@ @theme {
 }
 
+/* Judul, harga, dan logo memakai Keep on Truckin. Damion hanya cadangan bila file font gagal dimuat. */
+@theme {
+    --font-script: 'Keep on Truckin', 'Damion', 'Brush Script MT', cursive;
+}
+
 @layer base {
     html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
@@ -60,14 +78,8 @@ @layer components {
     /* Panel dengan lekukan setengah lingkaran di tepi atas */
     .panel { @apply relative mx-4 sm:mx-10; }
-    .lekuk::before {
-        content: '';
-        position: absolute;
-        left: 50%;
-        top: -1px;
-        width: 7rem;
-        height: 3.5rem;
-        translate: -50% 0;
-        border-radius: 0 0 7rem 7rem;
-        background: var(--color-navy);
+    /* Lekukan dipotong dari panel, jadi gradasi latar di belakangnya ikut terlihat */
+    .lekuk {
+        -webkit-mask: radial-gradient(3.5rem 3.5rem at 50% 0, transparent calc(100% - 1px), #000);
+        mask: radial-gradient(3.5rem 3.5rem at 50% 0, transparent calc(100% - 1px), #000);
     }
 
@@ -85,7 +97,7 @@ @layer components {
     .judul-hero {
         @apply font-script text-pink tracking-normal;
-        font-size: 17vw;
-        line-height: .9;
-        -webkit-text-stroke: .055em var(--color-navy);
+        font-size: clamp(2.6rem, .4rem + 6.9vw, 7.25rem);
+        line-height: .95;
+        -webkit-text-stroke: .045em var(--color-navy);
         paint-order: stroke fill;
     }
@@ -108,15 +120,23 @@ @layer components {
  */
 @layer components {
-    /* Latar biru tua dengan cahaya ungu lembut di beberapa titik */
-    body {
-        background-image:
-            radial-gradient(60rem 40rem at 10% 0%, rgb(66 45 214 / .55), transparent 70%),
-            radial-gradient(50rem 50rem at 100% 35%, rgb(52 32 190 / .4), transparent 70%),
-            radial-gradient(60rem 45rem at 0% 75%, rgb(66 45 214 / .35), transparent 70%);
-        background-color: var(--color-navy);
+    /*
+     * Tiga gradasi utama. Ubah di sini supaya seluruh website ikut berubah.
+     * utama: latar halaman, biru tua ke ungu
+     * panel: panel merah muda
+     * aksen: lencana dan sorotan kecil
+     */
+    :root {
+        --gradasi-utama: linear-gradient(175deg, #0b0566 0%, #110983 22%, #23139e 48%, #3a1cb2 72%, #5226b6 100%);
+        --gradasi-cahaya:
+            radial-gradient(55rem 38rem at 85% 6%, rgb(253 207 207 / .22), transparent 70%),
+            radial-gradient(50rem 40rem at 0% 40%, rgb(96 60 230 / .35), transparent 70%),
+            radial-gradient(45rem 40rem at 100% 80%, rgb(245 175 175 / .14), transparent 70%);
+        --gradasi-panel: linear-gradient(165deg, #ffe6e6 0%, var(--color-pink) 45%, #f8baba 100%);
+        --gradasi-aksen: linear-gradient(120deg, #ffe9ec 0%, var(--color-pink) 40%, #f59fb0 100%);
     }
 
-    /* Panel merah muda: dari merah muda terang ke merah muda tua */
-    .bg-pink { background-image: linear-gradient(165deg, #ffe6e6 0%, var(--color-pink) 45%, #f8baba 100%); }
+    body { background: var(--gradasi-cahaya), var(--gradasi-utama); background-color: var(--color-navy); }
+
+    .bg-pink { background-image: var(--gradasi-panel); }
     .bg-rose { background-image: linear-gradient(165deg, #f9c3c3, var(--color-rose)); }
 
@@ -157,12 +177,72 @@ @layer components {
     }
 
-    /* Foto hero diberi bayangan gelap tipis di tepi bawah supaya tombol lebih menonjol */
-    .judul-hero ~ div::after {
-        content: '';
+}
+
+/*
+ * Hero: judul besar dengan foto makanan bertumpuk.
+ * Urutan lapisan dari belakang: foto meja pudar, dekorasi transparan,
+ * makanan jauh, makanan samping, piring utama, judul, lalu satu makanan di depan judul.
+ */
+@layer components {
+    .hero { isolation: isolate; background: radial-gradient(42rem 30rem at 50% 42%, rgb(253 207 207 / .2), transparent 70%); }
+
+    .hero-latar {
         position: absolute;
         inset: 0;
-        pointer-events: none;
-        background: linear-gradient(180deg, transparent 60%, rgb(17 9 131 / .35));
-        clip-path: polygon(1.75rem 0, 100% 0, 100% calc(100% - 1.75rem), calc(100% - 1.75rem) 100%, 0 100%, 0 1.75rem);
+        z-index: -2;
+        width: 100%;
+        height: 100%;
+        object-fit: cover;
+        opacity: .16;
+        mix-blend-mode: luminosity;
+        -webkit-mask: radial-gradient(ellipse 75% 70% at 50% 45%, #000 30%, transparent 85%);
+        mask: radial-gradient(ellipse 75% 70% at 50% 45%, #000 30%, transparent 85%);
+    }
+
+    .hero-bulat { position: absolute; z-index: -1; border-radius: 9999px; filter: blur(3.5rem); pointer-events: none; }
+    .hero-bulat-1 { width: 26rem; height: 26rem; left: -6rem; top: 4rem; background: rgb(245 159 176 / .35); }
+    .hero-bulat-2 { width: 22rem; height: 22rem; right: -4rem; bottom: -2rem; background: rgb(120 80 255 / .45); }
+    .hero-cincin {
+        position: absolute; z-index: -1; pointer-events: none;
+        width: 34rem; height: 34rem; left: 50%; top: 52%; translate: -50% -50%;
+        border: 2px dashed rgb(253 207 207 / .35); border-radius: 9999px;
+    }
+
+    .hero-makanan { position: absolute; pointer-events: none; user-select: none; height: auto; }
+
+    /* Piring utama di belakang judul */
+    .hero-piring { z-index: 3; width: min(30rem, 62vw); left: 50%; top: 50%; translate: -12% -45%; opacity: .88; }
+    /* Makanan samping, sedikit transparan */
+    .hero-sup { z-index: 2; width: min(22rem, 40vw); left: -5rem; top: 6.5rem; opacity: .75; }
+    .hero-salad { z-index: 2; width: min(20rem, 38vw); right: -4rem; bottom: 1rem; opacity: .8; }
+    /* Makanan jauh, buram dan paling transparan */
+    .hero-minuman { z-index: 1; width: 9rem; right: 22%; top: 6rem; opacity: .38; }
+    /* Satu makanan di depan judul, menutup sedikit sudutnya */
+    .hero-kerang { z-index: 20; width: 7.5rem; left: calc(50% - 26rem); top: 9rem; rotate: -14deg; opacity: .97; }
+
+    /* Bayangan lembut, dan color grading yang sama dengan foto lain */
+    main .hero img.hero-makanan { filter: saturate(1.12) contrast(1.05) brightness(1.02) sepia(.06) drop-shadow(0 1.4rem 1.6rem rgb(5 0 60 / .45)); }
+    main .hero img.hero-minuman { filter: saturate(1.1) blur(3px); }
+
+    .hero-sapa {
+        display: inline-block; padding: .35rem 1.1rem; border-radius: 9999px;
+        background-image: var(--gradasi-aksen); color: var(--color-navy); font-weight: 700; letter-spacing: .06em;
+        box-shadow: 0 .5rem 1.5rem rgb(5 0 60 / .3);
+    }
+    .hero-deskripsi { text-shadow: 0 2px 12px rgb(5 0 60 / .8); }
+
+    /* HP: lebih sedikit makanan, posisinya digeser supaya judul tetap terbaca */
+    @media (max-width: 639px) {
+        .hero-piring { width: 20rem; opacity: .32; translate: -50% -50%; top: 46%; }
+        .hero-sup { width: 10rem; left: -3.5rem; top: 4.5rem; opacity: .8; }
+        .hero-salad { width: 10rem; right: -3rem; bottom: -1rem; }
+        .hero-kerang, .hero-minuman, .hero-cincin { display: none; }
+    }
+
+    /* Tablet: kerang dipindah supaya tidak menutup deskripsi */
+    @media (min-width: 640px) and (max-width: 1023px) {
+        .hero-piring { translate: -50% -48%; opacity: .5; }
+        .hero-kerang { left: 4%; top: 6.5rem; width: 6rem; }
+        .hero-salad { width: 15rem; bottom: -2.5rem; }
     }
 }
````

</details>

**`resources/css/animasi.css`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -4,5 +4,5 @@
  * dan layouts/app.blade.php. Semua animasi mati bila pengguna memilih "kurangi gerakan".
  *
- * Isi: animasi hero, muncul saat digulir, stok menipis berdenyut,
+ * Isi: animasi hero (makanan muncul lalu melayang), muncul saat digulir, stok menipis berdenyut,
  * pita teks berjalan, perpindahan halaman, dan mangkuk berputar.
  */
@@ -12,5 +12,25 @@ @media (prefers-reduced-motion: no-preference) {
     .judul-hero { animation: naik 1s cubic-bezier(.2, .7, .2, 1) both; }
     img[fetchpriority='high'] { animation: masuk-foto 1.3s .15s cubic-bezier(.2, .7, .2, 1) both; }
-    .judul-hero ~ div .btn-miring { animation: tempel 1s .7s cubic-bezier(.3, 1.4, .5, 1) backwards; }
+    .judul-hero ~ div .btn-miring { animation: tempel 1s .9s cubic-bezier(.3, 1.4, .5, 1) backwards; }
+    .judul-hero ~ div .btn { animation: naik .8s 1.05s cubic-bezier(.2, .7, .2, 1) backwards; }
+    .hero-sapa { animation: naik .7s cubic-bezier(.2, .7, .2, 1) backwards; }
+    .hero-deskripsi { animation: naik .9s .45s cubic-bezier(.2, .7, .2, 1) backwards; }
+
+    /* Makanan hero: muncul bergantian, lalu melayang pelan dengan irama berbeda-beda */
+    .hero-makanan {
+        animation:
+            masuk-makanan 1.1s var(--masuk, 0s) cubic-bezier(.2, .9, .3, 1.2) backwards,
+            melayang var(--irama, 7s) calc(var(--masuk, 0s) + 1.1s) ease-in-out infinite alternate;
+    }
+    .hero-piring { --masuk: .25s; --irama: 8s; }
+    .hero-sup { --masuk: .45s; --irama: 6.5s; }
+    .hero-salad { --masuk: .6s; --irama: 7.5s; }
+    .hero-kerang { --masuk: .85s; --irama: 5.5s; }
+    .hero-minuman { --masuk: .1s; --irama: 9s; }
+
+    /* Dekorasi transparan bergerak sangat pelan */
+    .hero-bulat-1 { animation: hanyut 14s ease-in-out infinite alternate; }
+    .hero-bulat-2 { animation: hanyut 17s ease-in-out infinite alternate-reverse; }
+    .hero-cincin { animation: putar 60s linear infinite; }
 
     /* 2. Muncul saat digulir. Kelas .anim dan .muncul dipasang oleh animasi.js */
@@ -62,4 +82,21 @@ @keyframes muncul-halaman {
 }
 
+@keyframes masuk-makanan {
+    from { opacity: 0; scale: .7; }
+}
+
+@keyframes melayang {
+    from { transform: translateY(-.6rem) rotate(-2deg); }
+    to { transform: translateY(.8rem) rotate(2.5deg); }
+}
+
+@keyframes hanyut {
+    to { transform: translate(3rem, 2rem) scale(1.1); }
+}
+
+@keyframes putar {
+    to { rotate: 360deg; }
+}
+
 @keyframes naik {
     from { opacity: 0; translate: 0 3rem; }
````

</details>

**`resources/views/home.blade.php`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -5,23 +5,35 @@
 @section('content')
 
-{{-- 1. Hero --}}
-<section class="relative pt-24 sm:pt-20">
-    <h1 class="judul-hero relative z-10 whitespace-nowrap text-center">KantinHemat.</h1>
-
-    <div class="relative mx-4 -mt-[6vw] sm:mx-10">
-        <img
-            src="{{ asset('images/hero/hero-1920.webp') }}"
-            srcset="{{ asset('images/hero/hero-960.webp') }} 960w, {{ asset('images/hero/hero-1920.webp') }} 1920w"
-            sizes="(min-width: 640px) calc(100vw - 5rem), 100vw"
-            alt="Meja penuh hidangan dilihat dari atas: mi kuah, lumpia, salad, dan nasi"
-            width="1920" height="1080" fetchpriority="high"
-            class="potong aspect-4/5 w-full object-cover sm:aspect-video"
-        >
-        <a href="{{ route('makanan.index') }}" class="btn-miring absolute -bottom-6 right-6 z-10 sm:right-[8%]">Lihat makanan</a>
+{{-- 1. Hero: judul besar dengan foto makanan bertumpuk, semua dari foto hero --}}
+<section class="hero relative overflow-hidden px-5 pb-24 pt-36 sm:min-h-[46rem] sm:pb-28 sm:pt-44 lg:min-h-[48rem]">
+    <img
+        src="{{ asset('images/hero/hero-1920.webp') }}"
+        srcset="{{ asset('images/hero/hero-960.webp') }} 960w, {{ asset('images/hero/hero-1920.webp') }} 1920w"
+        sizes="100vw" alt="" width="1920" height="1080" fetchpriority="high" class="hero-latar"
+    >
+
+    <span class="hero-bulat hero-bulat-1" aria-hidden="true"></span>
+    <span class="hero-bulat hero-bulat-2" aria-hidden="true"></span>
+    <span class="hero-cincin" aria-hidden="true"></span>
+
+    <img src="{{ asset('images/hero/melayang-minuman.webp') }}" alt="" width="380" height="380" class="hero-makanan hero-minuman">
+    <img src="{{ asset('images/hero/melayang-sup.webp') }}" alt="" width="720" height="720" class="hero-makanan hero-sup">
+    <img src="{{ asset('images/hero/melayang-salad.webp') }}" alt="" width="640" height="640" class="hero-makanan hero-salad">
+    <img src="{{ asset('images/hero/melayang-piring.webp') }}" alt="" width="900" height="900" class="hero-makanan hero-piring">
+    <img src="{{ asset('images/hero/melayang-kerang.webp') }}" alt="" width="440" height="599" class="hero-makanan hero-kerang">
+
+    <div class="relative z-10 mx-auto max-w-6xl text-center">
+        <p class="hero-sapa">Makanan layak, harga diskon</p>
+        <h1 class="judul-hero mt-7">Makan Enak,<br>Hemat Setiap Hari!</h1>
+        <p class="hero-deskripsi mx-auto mt-8 max-w-xl text-xl">Temukan makanan layak konsumsi dari kantin dan warung sekitar kampus dengan harga diskon. Pesan lebih mudah melalui KantinHemat.</p>
+        <div class="mt-11 flex flex-wrap items-center justify-center gap-x-8 gap-y-5">
+            <a href="{{ route('makanan.index') }}" class="btn-miring">Jelajahi menu</a>
+            <a href="{{ auth()->check() ? route('makanan.index') : route('register') }}" class="btn">Mulai pesan</a>
+        </div>
     </div>
 </section>
 
 {{-- Teks berjalan --}}
-<div class="overflow-hidden pb-6 pt-20 sm:pt-24">
+<div class="overflow-hidden pb-6 pt-2 sm:pt-4">
 <div class="pita -mx-[5%] -rotate-2 bg-pink py-3 text-navy" role="note" aria-label="Makanan layak konsumsi, harga diskon, ambil di tempat, kurangi makanan terbuang">
     <div class="pita-isi flex w-max" aria-hidden="true">
@@ -68,6 +80,7 @@ class="absolute -right-24 bottom-6 w-48 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)
         </div>
 
-        <a href="{{ route('makanan.index') }}" class="btn-miring absolute -bottom-7 left-1/2 -ml-32 w-64">Semua makanan</a>
     </section>
+    {{-- Tombol di luar panel, karena panel berlekuk memotong apa pun yang keluar dari tepinya --}}
+    <div class="relative z-10 -mt-7 text-center"><a href="{{ route('makanan.index') }}" class="btn-miring w-64">Semua makanan</a></div>
 @endif
 
@@ -79,5 +92,5 @@ class="absolute -right-24 bottom-6 w-48 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)
             @foreach ($kategoris as $kategori)
                 <li>
-                    <a href="{{ route('makanan.index', ['kategori_id' => $kategori->id]) }}" class="decoration-2 underline-offset-8 transition-colors hover:text-pink hover:underline">
+                    <a href="{{ route('makanan.index', ['kategori_id' => $kategori->id]) }}" class="font-script tracking-normal decoration-2 underline-offset-8 transition-colors hover:text-pink hover:underline">
                         {{ $kategori->nama_kategori }}<sup class="ml-1 text-lg">{{ $kategori->makanans_count }}</sup>
                     </a>
````

</details>

**`resources/views/layouts/footer.blade.php`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -20,5 +20,5 @@
                 <a href="{{ route('home') }}#cara-pesan" class="hover:underline">Cara pesan</a>
             </nav>
-            <p class="font-script text-[17vw] leading-none sm:text-[15vw] tracking-normal lg:text-[8.6vw]" aria-hidden="true">KantinHemat.</p>
+            <p class="font-script text-[12.5vw] leading-none tracking-normal sm:text-[11.5vw] lg:text-[6.6vw]" aria-hidden="true">KantinHemat.</p>
         </div>
     </div>
````

</details>

#### Kode font Arsenica dan judul tanpa gradasi (Langkah 2)

File baru: `public/fonts/bagnard/Bagnard.woff2`, `public/fonts/bagnard/OFL.txt`, dan `public/fonts/arsenica/README.md`. Folder `public/fonts/keep-on-truckin/` dihapus. File `ArsenicaTrial-Extrabold.ttf` disalin manual, tidak ada di GitHub.

<details><summary>Lihat kode</summary>

````diff
diff --git a/.gitignore b/.gitignore
index 7be55e2..001d0ff 100644
--- a/.gitignore
+++ b/.gitignore
@@ -25,3 +25,7 @@ _ide_helper.php
 Homestead.json
 Homestead.yaml
 Thumbs.db
+
+# Font Arsenica: lisensinya melarang file font disebarkan. Lihat public/fonts/arsenica/README.md
+/public/fonts/arsenica/*.ttf
+/public/fonts/arsenica/*.otf
diff --git a/resources/css/app.css b/resources/css/app.css
index da4b1c0..3a70862 100644
--- a/resources/css/app.css
+++ b/resources/css/app.css
@@ -1,17 +1,30 @@
-@import '@fontsource/damion/latin-400.css';
 @import '@fontsource-variable/alegreya/wght.css';
 @import 'tailwindcss';
 
 @source '../../storage/framework/views/*.php';
 
 /*
- * Font judul: Keep on Truckin' FW (c) 2003 Brain Eaters Font Co./Brad O. Nelson.
- * Gratis untuk proyek pribadi dan non-komersial, boleh disebarkan asal PDF Read Me ikut disertakan.
- * File dan lisensinya ada di public/fonts/keep-on-truckin/. Jangan dipakai untuk usaha berbayar.
+ * Font judul: Arsenica Trial Extrabold.
+ * Font: Arsenica Family by Zetafonts - http://www.zetafonts.com/collection/6238
+ * Lisensi non-komersial dengan kredit, dan file font tidak boleh disebarkan,
+ * jadi file .ttf tidak ada di GitHub. Cara memasangnya: public/fonts/arsenica/README.md
+ *
+ * Versi Trial tidak punya angka. Karena itu font ini hanya dipakai untuk huruf dan tanda baca
+ * (unicode-range di bawah tidak memuat 0-9 dan %), dan angka otomatis memakai Bagnard.
  */
 @font-face {
-    font-family: 'Keep on Truckin';
-    src: url('/fonts/keep-on-truckin/KeeponTruckin.ttf') format('truetype');
+    font-family: 'Arsenica';
+    src: url('/fonts/arsenica/ArsenicaTrial-Extrabold.ttf') format('truetype');
+    font-weight: normal;
+    font-style: normal;
+    font-display: swap;
+    unicode-range: U+0020-0024, U+0026-002F, U+003A-007E, U+00A0-00FF, U+2010-2027;
+}
+
+/* Bagnard (c) 2015 Sebastien Sanfilippo, SIL Open Font License. Untuk angka, harga, dan cadangan judul. */
+@font-face {
+    font-family: 'Bagnard';
+    src: url('/fonts/bagnard/Bagnard.woff2') format('woff2');
     font-weight: normal;
     font-style: normal;
     font-display: swap;
@@ -34,9 +47,12 @@ @theme {
     --default-font-family: var(--font-serif);
 }
 
-/* Judul, harga, dan logo memakai Keep on Truckin. Damion hanya cadangan bila file font gagal dimuat. */
+/* Judul dan logo memakai Arsenica, angka dan harga memakai Bagnard.
+ * Blok ini menimpa --font-script di @theme pertama (baris Damion di sana sengaja dibiarkan
+ * agar tidak bentrok dengan cabang harga-diskon). */
 @theme {
-    --font-script: 'Keep on Truckin', 'Damion', 'Brush Script MT', cursive;
+    --font-script: 'Arsenica', 'Bagnard', Georgia, serif;
+    --font-angka: 'Bagnard', Georgia, serif;
 }
 
 @layer base {
@@ -52,7 +68,7 @@ @layer base {
 @layer components {
     .judul { @apply font-script leading-none tracking-normal; font-size: clamp(2.5rem, 1.9rem + 2.4vw, 3.5rem); }
     .judul-kecil { @apply font-script leading-none tracking-normal text-3xl; }
-    .harga { @apply font-script tracking-normal text-2xl leading-none; }
+    .harga { @apply font-angka tracking-normal text-2xl leading-none; }
 
     /* Tombol miring khas referensi */
     .btn-miring {
@@ -143,22 +159,6 @@ @layer components {
     /* Panel putih dengan sedikit rona merah muda di bawah */
     [data-tone='light'].bg-white, [data-tone='light'] > .bg-white { background-image: linear-gradient(180deg, #fff 55%, #fff4f4); }
 
-    /* Judul hero bergradasi merah muda ke putih */
-    .judul-hero {
-        background-image: linear-gradient(180deg, #fff3f3 10%, var(--color-pink) 55%, #f39fa6 95%);
-        -webkit-background-clip: text;
-        background-clip: text;
-        color: transparent;
-    }
-
-    /* Judul di atas latar biru tua: putih ke merah muda */
-    .judul:not([data-tone='light'] .judul, footer .judul) {
-        background-image: linear-gradient(180deg, #fff, #ffd9d9);
-        -webkit-background-clip: text;
-        background-clip: text;
-        color: transparent;
-    }
-
     /* Tombol biru bergradasi */
     .btn { background-image: linear-gradient(135deg, #2a1cc4, var(--color-navy) 65%); }
     .btn:hover { background-image: none; }
diff --git a/resources/views/layouts/footer.blade.php b/resources/views/layouts/footer.blade.php
index def6ee9..a763aaa 100644
--- a/resources/views/layouts/footer.blade.php
+++ b/resources/views/layouts/footer.blade.php
@@ -23,5 +23,6 @@
         </div>
     </div>
 
-    <p class="bg-rose px-5 py-2.5 text-base sm:px-16">&copy; {{ now()->year }} KantinHemat. Proyek mahasiswa, dibuat untuk tugas kuliah.</p>
+    <p class="bg-rose px-5 py-2.5 text-base sm:px-16">&copy; {{ now()->year }} KantinHemat. Proyek mahasiswa, dibuat untuk tugas kuliah.
+        <span class="block sm:inline">Font: Arsenica Family by <a href="http://www.zetafonts.com/collection/6238" class="underline underline-offset-2">Zetafonts</a>.</span></p>
 </footer>
````

</details>

#### Kode animasi Langkah 8

**`resources/views/components/harga.blade.php`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -1,13 +1,14 @@
-{{-- Label harga: harga asli dicoret hitam, harga diskon merah, dan persen hemat. --}}
+{{-- Label harga: harga asli dicoret hitam, harga diskon merah, dan persen hemat.
+     Kelas coret, harga-baru, dan lencana-hemat dipakai animasi di app.css. --}}
 @props(['makanan', 'besar' => false])
 @php($persen = $makanan->persen_diskon)
 
-<span {{ $attributes->class(['inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 bg-white', $besar ? 'px-5 py-4' : 'px-3 py-2']) }}>
+<span {{ $attributes->class(['label-harga', 'label-harga-besar' => $besar, 'inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 bg-white', $besar ? 'px-5 py-4' : 'px-3 py-2']) }}>
     @if ($persen > 0)
-        <s @class(['text-black decoration-black decoration-2', $besar ? 'text-2xl' : 'text-base'])><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
+        <s @class(['coret text-black decoration-black decoration-2', $besar ? 'text-2xl' : 'text-base'])><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
     @endif
-    <span @class(['harga text-diskon', 'text-5xl' => $besar])><span class="sr-only">Harga diskon </span>@rupiah($makanan->harga_diskon)</span>
+    <span @class(['harga-baru harga text-diskon', 'text-5xl' => $besar])><span class="sr-only">Harga diskon </span>@rupiah($makanan->harga_diskon)</span>
     @if ($persen > 0)
-        <span @class(['whitespace-nowrap bg-diskon px-2 font-bold text-white', $besar ? 'text-lg' : 'text-sm'])>Hemat {{ $persen }}%</span>
+        <span @class(['lencana-hemat whitespace-nowrap bg-diskon px-2 font-bold text-white', $besar ? 'text-lg' : 'text-sm'])>Hemat {{ $persen }}%</span>
     @endif
 </span>
````

</details>

**`resources/css/app.css`** (ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -105,2 +105,40 @@ @media (prefers-reduced-motion: reduce) {
     dialog.laci[open] { animation: none; }
 }
+
+/*
+ * Animasi label harga: garis coret tergambar di atas harga asli,
+ * lalu harga diskon dan persen hemat muncul.
+ * Di kartu makanan, animasi berjalan saat kartu muncul (kelas .anim dan .muncul dari animasi.js).
+ * Di halaman detail, animasi berjalan saat halaman dibuka.
+ */
+@media (prefers-reduced-motion: no-preference) {
+    .coret { position: relative; text-decoration: none; }
+    .coret::after {
+        content: '';
+        position: absolute;
+        inset-inline: -.15em;
+        top: 52%;
+        height: max(2px, .09em);
+        background: #000;
+        transform-origin: left;
+    }
+
+    .anim-siap .anim:not(.muncul) .coret::after { scale: 0 1; }
+    .anim-siap .anim:not(.muncul) :is(.harga-baru, .lencana-hemat) { opacity: 0; }
+
+    .anim-siap .anim.muncul .coret::after { animation: gores .55s calc(var(--tunda, 0ms) + .4s) cubic-bezier(.6, 0, .2, 1) backwards; }
+    .anim-siap .anim.muncul .harga-baru { animation: letup .6s calc(var(--tunda, 0ms) + .85s) cubic-bezier(.3, 1.6, .5, 1) backwards; }
+    .anim-siap .anim.muncul .lencana-hemat { animation: letup .5s calc(var(--tunda, 0ms) + 1.15s) cubic-bezier(.3, 1.6, .5, 1) backwards; }
+
+    .label-harga-besar .coret::after { animation: gores .6s .5s cubic-bezier(.6, 0, .2, 1) backwards; }
+    .label-harga-besar .harga-baru { animation: letup .65s 1s cubic-bezier(.3, 1.6, .5, 1) backwards; }
+    .label-harga-besar .lencana-hemat { animation: letup .5s 1.3s cubic-bezier(.3, 1.6, .5, 1) backwards; }
+}
+
+@keyframes gores {
+    from { scale: 0 1; }
+}
+
+@keyframes letup {
+    from { opacity: 0; scale: .5; }
+}
````

</details>


---

## 6. Langkah 9: pengujian bersama dan presentasi

Semua anggota mengambil `main` terbaru:

```bash
git checkout main
git pull origin main
composer install
npm install
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

| Yang diuji | Penguji |
|---|---|
| Daftar, masuk, keluar, dan pembatasan halaman tiap peran | Friza |
| Admin menambah mitra, penjual barunya masuk | Friza |
| API `/api/makanan` dan `/api/kategori` | Friza |
| Tambah, ubah, hapus makanan, dan unggah foto lebih dari 2 MB (harus ditolak) | Elsa |
| Kategori, harga diskon, pembayaran tunai dan QRIS | Elsa |
| Pesan, batalkan, cek stok, dan pesan melebihi stok (harus ditolak) | Asmara |
| Tampilan di HP masing-masing | Asmara memimpin, semua mencoba |

### Alur demo presentasi

| Urutan | Yang ditunjukkan | Yang menjelaskan |
|---|---|---|
| 1 | Masalah makanan terbuang dan solusinya, lewat homepage | Asmara |
| 2 | Katalog, filter, dan harga diskon | Elsa |
| 3 | Mahasiswa memesan satu makanan | Asmara |
| 4 | Penjual menandai siap diambil, stok berkurang | Asmara |
| 5 | Pembayaran tunai dan kembalian | Elsa |
| 6 | Admin menambah mitra toko, lalu API | Friza |

Pasang proyek di laptop presentasi sehari sebelumnya, dan jalankan `npm run build` saat ada internet.

---

## 7. Aturan bersama

**Kerja tim**

1. Satu file punya satu pemilik. Bila perlu mengubah file orang lain, tanya dulu.
2. `routes/web.php`, `app.css`, dan `layouts/` dipakai bersama. Kabari grup sebelum mengubahnya.
3. Migration yang sudah digabung tidak diubah. Buat migration baru.
4. Jangan memakai `git push --force`, `git reset --hard`, atau menghapus branch orang lain.

**Bila terjadi konflik saat `git merge origin/main`**

1. Buka file yang ditandai, cari `<<<<<<<`, `=======`, dan `>>>>>>>`.
2. Pilih atau gabungkan isinya bersama pemilik file, lalu hapus ketiga tanda itu.
3. Jalankan `git add nama-file`, lalu `git commit`, lalu `php artisan test`.

**Aturan aplikasi**

| Aturan | Isi |
|---|---|
| Pembayaran | Di kios, tunai atau QRIS, dan selalu dicatat penjual di web |
| Pesanan dibatalkan | Tidak dihapus, tetap ada di riwayat |
| Database | SQLite |
| Mahasiswa membatalkan | Hanya saat status Menunggu |
| Penjual membatalkan | Saat Menunggu atau Siap diambil |
| Mitra toko | Ditambah admin, atau penjual mendaftar sendiri. Satu akun untuk satu toko |
| Toko atau makanan dengan pesanan berjalan | Tidak bisa dihapus |

---

## 8. Kode lengkap per langkah

Kode ini sudah ada di branch masing-masing, jadi **tidak perlu disalin satu per satu**. Bagian ini untuk dibaca dan dipelajari. Urutannya mengikuti cara membangunnya: konfigurasi, database, model, aturan, controller, route, tampilan, lalu test.

Cara membaca:

- **File baru** dan **ganti seluruh isi file**: kode ditampilkan utuh.
- **Ubah sebagian**: hanya bagian yang berubah. Baris diawali `+` ditambahkan, baris diawali `-` dihapus.
- Klik **Lihat kode** untuk membukanya di GitHub.

`package-lock.json` tidak ditampilkan karena dibuat otomatis oleh `npm install`.

### Kode Langkah 1: Perbaikan dasar

**1.1 `.env.example`** (Konfigurasi, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -1,3 +1,3 @@
-APP_NAME=Laravel
+APP_NAME=KantinHemat
 APP_ENV=local
 APP_KEY=
@@ -5,7 +5,8 @@ APP_DEBUG=true
 APP_URL=http://localhost:8000
 
-APP_LOCALE=en
+APP_LOCALE=id
+APP_TIMEZONE=Asia/Jakarta
 APP_FALLBACK_LOCALE=en
-APP_FAKER_LOCALE=en_US
+APP_FAKER_LOCALE=id_ID
 
 APP_MAINTENANCE_DRIVER=file
````

</details>

**1.2 `config/app.php`** (Konfigurasi, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -14,5 +14,5 @@
     */
 
-    'name' => env('APP_NAME', 'Laravel'),
+    'name' => env('APP_NAME', 'KantinHemat'),
 
     /*
@@ -66,5 +66,5 @@
     */
 
-    'timezone' => 'UTC',
+    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
 
     /*
@@ -79,5 +79,5 @@
     */
 
-    'locale' => env('APP_LOCALE', 'en'),
+    'locale' => env('APP_LOCALE', 'id'),
 
     'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
````

</details>

**1.3 `app/Models/Makanan.php`** (Model, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -30,4 +30,14 @@ class Makanan extends Model
     ];
 
+    // Foto unggahan ada di storage, foto bawaan proyek ada di public/images.
+    public function getFotoUrlAttribute(): ?string
+    {
+        if (! $this->foto) {
+            return null;
+        }
+
+        return asset(str_starts_with($this->foto, 'images/') ? $this->foto : 'storage/'.$this->foto);
+    }
+
     public function toko()
     {
````

</details>

**1.4 `app/Models/Toko.php`** (Model, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -18,4 +18,13 @@ class Toko extends Model
     ];
 
+    public function getFotoUrlAttribute(): ?string
+    {
+        if (! $this->foto) {
+            return null;
+        }
+
+        return asset(str_starts_with($this->foto, 'images/') ? $this->foto : 'storage/'.$this->foto);
+    }
+
     public function user()
     {
````

</details>

**1.5 `app/Http/Controllers/Controller.php`** (Controller, Backend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    // Kata kunci pencarian. Nilai selain teks (misalnya ?q[]=a) diabaikan.
    protected function kataKunci(Request $request): string
    {
        $q = $request->query('q');

        return is_string($q) ? mb_substr(trim($q), 0, 100) : '';
    }
}
````

</details>

**1.6 `app/Http/Controllers/MakananController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -13,6 +13,6 @@ class MakananController extends Controller
     public function index(Request $request)
     {
-        $q = $request->string('q')->trim()->toString();
-        $kategori_id = $request->integer('kategori_id');
+        $q = $this->kataKunci($request);
+        $kategori_id = is_numeric($request->query('kategori_id')) ? (int) $request->query('kategori_id') : 0;
 
         $kategoris = Kategori::orderBy('nama_kategori')->get();
````

</details>

**1.7 `app/Http/Controllers/TokoController.php`** (Controller, Backend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers;

use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        $q = $this->kataKunci($request);

        $tokos = Toko::withCount('makanans')
            ->when($q !== '', fn ($query) => $query->where('nama_toko', 'like', "%{$q}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('toko.index', compact('tokos', 'q'));
    }

    public function show(Toko $toko)
    {
        $makanans = $toko->makanans()
            ->with(['kategori', 'toko'])
            ->latest()
            ->paginate(12);

        return view('toko.show', compact('toko', 'makanans'));
    }

    public function mine(Request $request)
    {
        return view('toko.form', ['toko' => $request->user()->toko]);
    }

    // Selalu memakai toko milik user yang login, jadi toko orang lain tidak bisa diubah.
    public function save(Request $request)
    {
        $data = $request->validate([
            'nama_toko' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'kontak' => ['required', 'regex:/^[0-9+ -]{8,20}$/'],
            'jam_buka' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['foto']);

        $toko = $request->user()->toko()->withTrashed()->firstOrNew();
        $fotoLama = $toko->foto;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('toko', 'public');
        }

        $toko->fill($data);
        $toko->deleted_at = null;
        $toko->save();

        // Foto lama baru dihapus setelah data tersimpan.
        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('toko.saya')->with('ok', 'Profil toko disimpan.');
    }

    public function destroy(Request $request)
    {
        $request->user()->toko()->firstOrFail()->delete();

        return redirect()->route('toko.saya')->with('ok', 'Toko dihapus.');
    }
}
````

</details>

**1.8 `database/seeders/DatabaseSeeder.php`** (Seeder, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -11,15 +11,18 @@ class DatabaseSeeder extends Seeder
     use WithoutModelEvents;
 
-    /**
-     * Seed the application's database.
-     */
+    // Aman dijalankan berulang kali.
     public function run(): void
     {
-        // User::factory(10)->create();
+        $this->call(KategoriSeeder::class);
 
-        User::factory()->create([
-            'name' => 'Test User',
-            'email' => 'test@example.com',
-        ]);
+        User::firstOrCreate(
+            ['email' => 'test@example.com'],
+            ['name' => 'Test User', 'password' => 'password', 'role' => 'mahasiswa'],
+        );
+
+        // Akun contoh memakai kata sandi umum, jadi tidak boleh ada di server sungguhan.
+        if (! app()->isProduction()) {
+            $this->call(DemoSeeder::class);
+        }
     }
 }
````

</details>

**1.9 `database/seeders/DemoSeeder.php`** (Seeder, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Makanan;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk uji coba dan presentasi.
 * Nama toko, harga, dan stok adalah contoh, bukan data asli.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'mahasiswa@kantinhemat.test'],
            ['name' => 'Mahasiswa Contoh', 'password' => 'password123', 'role' => 'mahasiswa'],
        );

        $kategori = Kategori::pluck('id', 'nama_kategori');

        foreach ($this->tokos() as $i => $data) {
            $penjual = User::firstOrCreate(
                ['email' => 'penjual'.($i + 1).'@kantinhemat.test'],
                ['name' => 'Penjual Contoh '.($i + 1), 'password' => 'password123', 'role' => 'penjual'],
            );

            $toko = $penjual->toko()->withTrashed()->first()
                ?? $penjual->toko()->create($data['toko']);

            foreach ($data['makanans'] as [$nama, $foto, $kat, $asli, $diskon, $stok, $batas, $deskripsi]) {
                Makanan::withTrashed()->firstOrCreate(
                    ['toko_id' => $toko->id, 'nama_makanan' => $nama],
                    [
                        'kategori_id' => $kategori[$kat],
                        'deskripsi' => $deskripsi,
                        'harga_asli' => $asli,
                        'harga_diskon' => $diskon,
                        'stok' => $stok,
                        'batas_jam_ambil' => $batas,
                        'foto' => "images/foods/{$foto}.webp",
                    ],
                );
            }
        }
    }

    private function tokos(): array
    {
        return [
            [
                'toko' => ['nama_toko' => 'Dapur Nusantara', 'alamat' => 'Kantin kampus, kios 1', 'kontak' => '0812 0000 0001', 'jam_buka' => '08.00-22.00', 'foto' => 'images/foods/nasi-ayam-bakar.webp'],
                'makanans' => [
                    ['Nasi Ayam Bakar', 'nasi-ayam-bakar', 'Makanan Berat', 22000, 14000, 8, '21:30', 'Nasi putih, ayam bakar bumbu kecap, sambal, selada, dan timun.'],
                    ['Nasi Ayam Kremes', 'nasi-ayam-kremes', 'Makanan Berat', 21000, 13000, 6, '21:30', 'Ayam goreng dengan kremes, tahu goreng, lalapan, dan sambal.'],
                    ['Nasi Ayam Serundeng', 'nasi-ayam-serundeng', 'Makanan Berat', 20000, 12000, 5, '21:00', 'Ayam goreng bertabur serundeng, sambal, dan timun.'],
                    ['Nasi Bakar', 'nasi-bakar', 'Makanan Berat', 16000, 9000, 10, '21:00', 'Nasi berbumbu dibungkus daun pisang lalu dibakar.'],
                    ['Tempe Orek Cabai', 'tempe-orek', 'Makanan Berat', 10000, 6000, 12, '20:30', 'Tempe tumis manis pedas dengan cabai hijau dan merah.'],
                    ['Telur Balado', 'telur-balado', 'Makanan Berat', 9000, 5000, 14, '20:30', 'Telur rebus dengan bumbu balado merah.'],
                ],
            ],
            [
                'toko' => ['nama_toko' => 'Kuah Hangat', 'alamat' => 'Kantin kampus, kios 4', 'kontak' => '0812 0000 0002', 'jam_buka' => '09.00-22.00', 'foto' => 'images/foods/soto-ayam.webp'],
                'makanans' => [
                    ['Soto Ayam', 'soto-ayam', 'Makanan Berat', 17000, 11000, 9, '21:30', 'Kuah kuning, suwiran ayam, tauge, telur, dan jeruk nipis.'],
                    ['Bakso Kuah', 'bakso', 'Makanan Berat', 18000, 12000, 7, '21:30', 'Bakso sapi dengan kuah kaldu dan pangsit goreng.'],
                    ['Mie Ayam', 'mie-ayam', 'Makanan Berat', 15000, 10000, 11, '21:00', 'Mie dengan potongan ayam kecap dan daun bawang.'],
                    ['Dimsum Siomay', 'dimsum', 'Makanan Ringan', 16000, 10000, 8, '20:30', 'Siomay kukus dengan taburan wortel.'],
                    ['Rice Bowl Sambal Matah', 'rice-bowl', 'Makanan Berat', 20000, 13000, 0, '21:00', 'Nasi, telur, dan sambal matah dengan bawang merah segar.'],
                ],
            ],
            [
                'toko' => ['nama_toko' => 'Camilan Sore', 'alamat' => 'Kantin kampus, kios 7', 'kontak' => '0812 0000 0003', 'jam_buka' => '10.00-22.00', 'foto' => 'images/foods/takoyaki.webp'],
                'makanans' => [
                    ['Takoyaki', 'takoyaki', 'Makanan Ringan', 15000, 9000, 10, '21:30', 'Bola takoyaki dengan saus, mayones, dan nori.'],
                    ['Risoles Mayo', 'risoles-mayo', 'Makanan Ringan', 12000, 7000, 15, '21:30', 'Risoles isi telur, daging asap, dan mayones.'],
                    ['Pisang Cokelat Keju', 'pisang-cokelat-keju', 'Makanan Ringan', 14000, 8000, 9, '21:00', 'Pisang goreng dengan cokelat dan keju parut.'],
                    ['Dorayaki', 'dorayaki', 'Roti dan Kue', 10000, 6000, 12, '20:30', 'Kue dadar lembut dengan isian manis.'],
                    ['Nasi Ayam Telur Asin', 'nasi-ayam-telur-asin', 'Makanan Berat', 23000, 15000, 4, '21:00', 'Ayam goreng saus telur asin, nasi, dan tumis sayur.'],
                ],
            ],
        ];
    }
}
````

</details>

**1.10 `lang/id/auth.php`** (Bahasa, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

return [
    'failed' => 'Email atau kata sandi salah.',
    'password' => 'Kata sandi salah.',
    'throttle' => 'Terlalu banyak percobaan masuk. Coba lagi dalam :seconds detik.',
];
````

</details>

**1.11 `lang/id/validation.php`** (Bahasa, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

return [
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date_format' => 'Format :attribute tidak sesuai.',
    'decimal' => ':Attribute maksimal memiliki 2 angka desimal.',
    'email' => ':Attribute harus berupa alamat email yang benar.',
    'exists' => ':Attribute yang dipilih tidak tersedia.',
    'image' => ':Attribute harus berupa gambar.',
    'in' => ':Attribute yang dipilih tidak tersedia.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'lte' => ['numeric' => ':Attribute tidak boleh melebihi :value.'],
    'max' => [
        'file' => ':Attribute maksimal berukuran :max KB.',
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'mimes' => ':Attribute harus berformat :values.',
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'regex' => 'Format :attribute tidak sesuai.',
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah dipakai.',
    'uploaded' => ':Attribute gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
    'uuid' => ':Attribute tidak sesuai.',

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'role' => 'peran',
        'nama_toko' => 'nama toko',
        'alamat' => 'alamat',
        'kontak' => 'nomor kontak',
        'jam_buka' => 'jam buka',
        'foto' => 'foto',
        'kategori_id' => 'kategori',
        'nama_kategori' => 'nama kategori',
        'nama_makanan' => 'nama makanan',
        'deskripsi' => 'deskripsi',
        'harga_asli' => 'harga asli',
        'harga_diskon' => 'harga diskon',
        'stok' => 'stok',
        'batas_jam_ambil' => 'batas jam pengambilan',
        'jumlah' => 'jumlah',
        'token' => 'token pesanan',
        'status' => 'status',
    ],
];
````

</details>

**1.12 `resources/views/makanan/form.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -128,5 +128,5 @@ class="field"
 
             <img
-                src="{{ asset('storage/'.$makanan->foto) }}"
+                src="{{ $makanan->foto_url }}"
                 alt="{{ $makanan->nama_makanan }}"
                 class="w-48 aspect-4/3 object-cover rounded-2xl"
````

</details>

**1.13 `resources/views/makanan/index.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -65,5 +65,5 @@ class="group"
 
                 <img
-                    src="{{ asset('storage/'.$makanan->foto) }}"
+                    src="{{ $makanan->foto_url }}"
                     alt="{{ $makanan->nama_makanan }}"
                     class="aspect-4/3 w-full object-cover rounded-2xl"
````

</details>

**1.14 `resources/views/makanan/mine.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -24,5 +24,5 @@
             @if ($makanan->foto)
                 <img
-                    src="{{ asset('storage/'.$makanan->foto) }}"
+                    src="{{ $makanan->foto_url }}"
                     alt="{{ $makanan->nama_makanan }}"
                     class="aspect-4/3 w-full object-cover rounded-2xl"
````

</details>

**1.15 `resources/views/makanan/show.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -16,5 +16,5 @@
 
             <img
-                src="{{ asset('storage/'.$makanan->foto) }}"
+                src="{{ $makanan->foto_url }}"
                 alt="{{ $makanan->nama_makanan }}"
                 class="aspect-4/3 w-full object-cover rounded-2xl"
````

</details>

**1.16 `resources/views/toko/index.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -7,5 +7,5 @@
 @forelse ($tokos as $toko)
 <a href="{{ route('toko.show', $toko) }}" class="group">
-@if ($toko->foto)<img src="{{ asset('storage/'.$toko->foto) }}" alt="{{ $toko->nama_toko }}" class="aspect-4/3 w-full object-cover rounded-2xl">@endif
+@if ($toko->foto)<img src="{{ $toko->foto_url }}" alt="{{ $toko->nama_toko }}" class="aspect-4/3 w-full object-cover rounded-2xl">@endif
 <h2 class="mt-3 text-xl font-semibold group-hover:text-tomato">{{ $toko->nama_toko }}</h2>
 <p>{{ $toko->alamat }}</p>
````

</details>

**1.17 `resources/views/toko/show.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')
@section('title', $toko->nama_toko)
@section('content')
<h1 class="heading">{{ $toko->nama_toko }}</h1>
@if ($toko->foto)<img src="{{ $toko->foto_url }}" alt="{{ $toko->nama_toko }}" class="my-6 w-full max-w-2xl rounded-2xl">@endif
<p>{{ $toko->alamat }}</p><p>Jam buka: {{ $toko->jam_buka }}</p><p>Kontak: {{ $toko->kontak }}</p>
<h2 class="mt-10 text-2xl font-semibold">Makanan di toko ini</h2>
<ul class="mt-4 space-y-2">
@forelse ($makanans as $makanan)
<li><a class="underline" href="{{ route('makanan.show', $makanan) }}">{{ $makanan->nama_makanan }}</a> Rp{{ number_format($makanan->harga_diskon, 0, ',', '.') }}</li>
@empty
<li>Belum ada makanan.</li>
@endforelse
</ul>
<div class="mt-8">{{ $makanans->links() }}</div>
@endsection
````

</details>

**1.18 `tests/Feature/PerbaikanDasarTest.php`** (Test, Test, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Makanan;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerbaikanDasarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_seeder_mengisi_kategori_dan_aman_dijalankan_dua_kali(): void
    {
        $this->seed();
        $jumlah = [Kategori::count(), Toko::count(), Makanan::count(), User::count()];

        $this->seed();

        $this->assertSame([5, 3, 16, 5], $jumlah);
        $this->assertSame($jumlah, [Kategori::count(), Toko::count(), Makanan::count(), User::count()]);
    }

    public function test_detail_toko_menampilkan_makanannya_saja(): void
    {
        $this->seed();
        $toko = Toko::where('nama_toko', 'Kuah Hangat')->first();

        $this->get(route('toko.show', $toko))->assertOk()->assertSee('Soto Ayam')->assertDontSee('Takoyaki');
    }

    public function test_pencarian_dengan_nilai_aneh_tidak_error(): void
    {
        $this->get('/makanan?q[]=a&kategori_id[]=1')->assertOk();
        $this->get('/toko?q[]=a')->assertOk();
    }

    public function test_pencarian_toko_dengan_angka_nol(): void
    {
        $this->seed();

        $this->get('/toko?q=0')->assertOk()->assertDontSee('Kuah Hangat');
    }
}
````

</details>

### Kode Langkah 2: Tampilan utama

**2.1 `config/galeri.php`** (Konfigurasi, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

// Foto galeri di homepage: nama berkas di public/images/gallery, keterangan, lebar, tinggi.
return [
    ['soto-ayam', 'Soto ayam dengan telur dan jeruk nipis', 961, 640],
    ['telur-balado', 'Telur balado di piring', 512, 640],
    ['nasi-bakar', 'Nasi bakar dibungkus daun pisang', 960, 640],
    ['rice-bowl', 'Rice bowl dengan sambal matah', 640, 640],
    ['takoyaki', 'Takoyaki dengan saus dan nori', 874, 640],
    ['dorayaki', 'Dorayaki di keranjang', 640, 640],
    ['pisang-cokelat-keju', 'Pisang goreng dengan cokelat dan keju', 1117, 640],
    ['nasi-ayam-telur-asin', 'Nasi ayam saus telur asin', 640, 640],
    ['dimsum', 'Siomay kukus di klakat bambu', 960, 640],
    ['nasi-ayam-bakar', 'Nasi ayam bakar dengan sambal', 640, 640],
];
````

</details>

**2.2 `package.json`** (Konfigurasi, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -8,4 +8,6 @@
     },
     "devDependencies": {
+        "@fontsource-variable/alegreya": "^5.3.1",
+        "@fontsource/damion": "^5.3.1",
         "@tailwindcss/vite": "^4.0.0",
         "concurrently": "^10.0.3",
````

</details>

**2.3 `vite.config.js`** (Konfigurasi, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -1,5 +1,4 @@
 import { defineConfig } from 'vite';
 import laravel from 'laravel-vite-plugin';
-import { bunny } from 'laravel-vite-plugin/fonts';
 import tailwindcss from '@tailwindcss/vite';
 
@@ -9,10 +8,4 @@ export default defineConfig({
             input: ['resources/css/app.css', 'resources/js/app.js'],
             refresh: true,
-            fonts: [
-                bunny('Anton', { weights: [400] }),
-                bunny('Work Sans', {
-                    weights: [400, 500, 600],
-                }),
-            ],
         }),
         tailwindcss(),
````

</details>

**2.4 `app/Providers/AppServiceProvider.php`** (Provider, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -3,4 +3,6 @@
 namespace App\Providers;
 
+use Illuminate\Pagination\Paginator;
+use Illuminate\Support\Facades\Blade;
 use Illuminate\Support\ServiceProvider;
 
@@ -20,5 +22,8 @@ public function register(): void
     public function boot(): void
     {
-        //
+        Paginator::defaultView('components.paginasi');
+
+        // Pemakaian: @rupiah($makanan->harga_diskon) menghasilkan Rp9.000
+        Blade::directive('rupiah', fn (string $nilai) => "<?php echo 'Rp'.number_format((float) ({$nilai}), 0, ',', '.'); ?>");
     }
 }
````

</details>

**2.5 `app/Http/Controllers/HomeController.php`** (Controller, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Makanan;

class HomeController extends Controller
{
    public function index()
    {
        $tersedia = fn () => Makanan::with(['toko', 'kategori'])->whereHas('toko')->where('stok', '>', 0);

        // Unggulan: potongan harga terbesar yang stoknya masih ada.
        $unggulan = $tersedia()
            ->orderByRaw('(harga_asli - harga_diskon) desc')
            ->orderBy('id')
            ->take(4)
            ->get();

        $pilihan = $tersedia()
            ->whereNotIn('id', $unggulan->modelKeys())
            ->latest()
            ->latest('id')
            ->take(8)
            ->get();

        $kategoris = Kategori::withCount(['makanans' => fn ($query) => $query->whereHas('toko')])
            ->orderByDesc('makanans_count')
            ->get()
            ->where('makanans_count', '>', 0);

        return view('home', compact('unggulan', 'pilihan', 'kategoris'));
    }
}
````

</details>

**2.6 `app/Http/Controllers/MakananController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -29,6 +29,9 @@ public function index(Request $request)
                 $query->where('kategori_id', $kategori_id);
             })
+            // Makanan yang stoknya habis ditampilkan paling akhir.
+            ->orderByRaw('stok > 0 desc')
             ->latest()
-            ->paginate(9)
+            ->latest('id')
+            ->paginate(12)
             ->withQueryString();
````

</details>

**2.7 `routes/web.php`** (Route, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -2,10 +2,11 @@
 
 use App\Http\Controllers\AuthController;
+use App\Http\Controllers\HomeController;
 use App\Http\Controllers\TokoController;
 use App\Http\Controllers\MakananController;
 use Illuminate\Support\Facades\Route;
 
-// Halaman utama dan toko
-Route::get('/', [TokoController::class, 'index']);
+// Beranda dan toko
+Route::get('/', [HomeController::class, 'index'])->name('home');
 Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');
 Route::get('/toko/{toko}', [TokoController::class, 'show'])->whereNumber('toko')->name('toko.show');
````

</details>

**2.8 `resources/css/app.css`** (CSS, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````css
@import '@fontsource/damion/latin-400.css';
@import '@fontsource-variable/alegreya/wght.css';
@import 'tailwindcss';

@source '../../storage/framework/views/*.php';

/* Warna diambil dari referensi Wix wh-1155 */
@theme {
    --color-navy: #110983;
    --color-pink: #fdcfcf;
    --color-rose: #f5afaf;
    --font-script: 'Damion', 'Brush Script MT', cursive;
    --font-serif: 'Alegreya Variable', Georgia, serif;
    --default-font-family: var(--font-serif);
}

@layer base {
    html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
    body { @apply bg-navy text-white text-lg leading-snug tracking-wide; }
    /* Teks normal mewarisi warna section: navy di area terang, putih di area navy */
    [data-tone='light'] { @apply text-navy; }
    button { cursor: pointer; }
    :focus-visible { outline: 3px solid currentColor; outline-offset: 3px; }
    dialog { color: inherit; }
}

@layer components {
    .judul { @apply font-script leading-none tracking-normal; font-size: clamp(2.5rem, 1.9rem + 2.4vw, 3.5rem); }
    .judul-kecil { @apply font-script leading-none tracking-normal text-3xl; }
    .harga { @apply font-script tracking-normal text-2xl leading-none; }

    /* Tombol miring khas referensi */
    .btn-miring {
        @apply inline-block bg-white px-9 py-3.5 text-center text-lg tracking-[.14em] text-navy transition duration-300;
        transform: rotate(-4deg);
    }
    .btn-miring:hover { transform: rotate(0); @apply bg-rose; }

    .btn { @apply inline-block border border-navy bg-navy px-6 py-3 text-center tracking-[.08em] text-white transition; }
    .btn:hover { @apply bg-white text-navy; }
    .btn:disabled { @apply cursor-not-allowed opacity-50; }
    .btn-garis { @apply inline-block border border-current px-5 py-2.5 text-center tracking-[.08em] transition; }
    .btn-garis:hover { @apply bg-white text-navy; }
    [data-tone='light'] .btn-garis:hover { @apply bg-navy text-white; }
    .tautan { @apply underline decoration-1 underline-offset-4 hover:decoration-2; }

    /* Input hanya bergaris bawah */
    .field { @apply mt-1 block w-full rounded-none border-0 border-b border-current bg-transparent px-0 py-2 text-lg; }
    .field:focus { outline: none; box-shadow: 0 2px 0 currentColor; }
    select.field option { @apply bg-white text-navy; }
    .galat { @apply mt-1 block text-base font-bold; }

    /* Panel dengan lekukan setengah lingkaran di tepi atas */
    .panel { @apply relative mx-4 sm:mx-10; }
    .lekuk::before {
        content: '';
        position: absolute;
        left: 50%;
        top: -1px;
        width: 7rem;
        height: 3.5rem;
        translate: -50% 0;
        border-radius: 0 0 7rem 7rem;
        background: var(--color-navy);
    }

    /* Sudut foto terpotong */
    .potong { clip-path: polygon(1.75rem 0, 100% 0, 100% calc(100% - 1.75rem), calc(100% - 1.75rem) 100%, 0 100%, 0 1.75rem); }

    /* Tepi bergerigi seperti struk */
    .struk {
        padding-bottom: 3rem;
        -webkit-mask: radial-gradient(circle at 50% 100%, transparent 7px, #000 7.5px) 50% 100% / 20px 100% repeat-x;
        mask: radial-gradient(circle at 50% 100%, transparent 7px, #000 7.5px) 50% 100% / 20px 100% repeat-x;
    }

    /* Judul hero memakai garis tepi navy supaya tetap terbaca di atas foto */
    .judul-hero {
        @apply font-script text-pink tracking-normal;
        font-size: 17vw;
        line-height: .9;
        -webkit-text-stroke: .055em var(--color-navy);
        paint-order: stroke fill;
    }

    .lencana { @apply inline-block whitespace-nowrap border border-navy px-3 py-1 text-base leading-tight; }
    .galeri { scrollbar-width: none; scroll-snap-type: x proximity; }
    .galeri::-webkit-scrollbar { display: none; }

    dialog.modal { @apply m-auto w-[min(30rem,calc(100vw-2rem))] bg-white p-8 text-navy; }
    dialog::backdrop { background: rgb(17 9 131 / .6); }
    dialog.laci { @apply m-0 ml-auto h-dvh max-h-none w-[min(30rem,100vw)] max-w-none overflow-y-auto bg-rose p-6 text-navy; }
    dialog.laci[open] { animation: geser .35s ease-out; }

    .pesan { @apply fixed bottom-6 left-1/2 z-50 w-max max-w-[calc(100vw-2rem)] -translate-x-1/2 bg-white px-6 py-4 text-navy shadow-[0_0_0_2px_var(--color-navy)]; animation: hilang .5s 6s forwards; }
}

@keyframes geser { from { translate: 100% 0; } }
@keyframes hilang { to { opacity: 0; visibility: hidden; } }

@media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    *, ::before, ::after { transition-duration: .01ms !important; }
    dialog.laci[open] { animation: none; }
}
````

</details>

**2.9 `resources/js/app.js`** (JavaScript, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````js
// Buka dan tutup dialog: data-buka="id" dan data-tutup
document.addEventListener('click', (e) => {
    const buka = e.target.closest('[data-buka]');
    if (buka) {
        // Form di dalam dialog konfirmasi tetap memakai validasi browser.
        const form = buka.closest('form');
        if (form && !form.reportValidity()) return;
        document.getElementById(buka.dataset.buka)?.showModal();
    }
    if (e.target.closest('[data-tutup]')) e.target.closest('dialog')?.close();
    // Klik di luar isi dialog ikut menutup.
    if (e.target.matches('dialog[open]')) e.target.close();
});

// Cegah tombol kirim tertekan dua kali.
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (form.method === 'get' || form.method === 'dialog') return;
    if (form.dataset.terkirim) return e.preventDefault();
    form.dataset.terkirim = '1';
});
window.addEventListener('pageshow', () => document.querySelectorAll('form[data-terkirim]').forEach((f) => delete f.dataset.terkirim));

// Panah galeri
document.querySelectorAll('[data-galeri]').forEach((g) => {
    const jalur = g.querySelector('.galeri');
    g.querySelectorAll('[data-arah]').forEach((b) => b.addEventListener('click', () => {
        jalur.scrollBy({ left: Number(b.dataset.arah) * jalur.clientWidth * 0.7, behavior: 'smooth' });
    }));
});

// Perkiraan total di form pesanan. Total yang sah tetap dihitung server.
document.querySelectorAll('[data-pesan]').forEach((form) => {
    const jumlah = form.querySelector('[name="jumlah"]');
    const harga = Number(form.dataset.harga);
    const hitung = () => {
        const n = Math.max(0, parseInt(jumlah.value, 10) || 0);
        form.querySelectorAll('[data-total]').forEach((el) => { el.textContent = 'Rp' + (n * harga).toLocaleString('id-ID'); });
        form.querySelectorAll('[data-jumlah]').forEach((el) => { el.textContent = n; });
    };
    jumlah.addEventListener('input', hitung);
    form.querySelectorAll('[data-ubah]').forEach((b) => b.addEventListener('click', () => {
        const n = (parseInt(jumlah.value, 10) || 0) + Number(b.dataset.ubah);
        jumlah.value = Math.min(Number(jumlah.max), Math.max(1, n));
        hitung();
    }));
    hitung();
});
````

</details>

**2.10 `resources/views/layouts/akun.blade.php`** (Layout, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@guest
    <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
    <a href="{{ route('register') }}" class="hover:underline">Daftar</a>
@else
    @if (auth()->user()->role === 'penjual')
        <a href="{{ route('toko.saya') }}" class="hover:underline">Toko saya</a>
        <a href="{{ route('makanan.saya') }}" class="hover:underline">Makanan saya</a>
    @endif
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="hover:underline">Keluar</button>
    </form>
@endguest
````

</details>

**2.11 `resources/views/layouts/app.blade.php`** (Layout, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pesan makanan kantin kampus dengan harga hemat, lalu ambil sebelum batas jamnya.">
    <meta name="theme-color" content="#110983">

    <title>@yield('title') | KantinHemat</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col overflow-x-clip">
    <a href="#isi" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-white focus:p-3 focus:text-navy">Lewati ke isi</a>

    {{-- Logo dan tautan ikut tergulir, hanya tombol menu yang tetap di layar. --}}
    <header class="absolute inset-x-0 top-0 z-40 flex items-start justify-between px-5 pt-4 sm:px-16 sm:pt-5">
        <a href="{{ route('home') }}" class="block leading-tight">
            <span class="judul-kecil">KantinHemat.</span>
            <span class="hidden text-base sm:block">Makanan kantin, harga hemat</span>
        </a>

        <button type="button" data-buka="menu" aria-label="Buka menu"
            class="fixed right-5 top-4 flex size-14 flex-col items-center justify-center gap-2 rounded-full bg-navy text-white sm:right-16 sm:top-5 md:left-1/2 md:right-auto md:-translate-x-1/2">
            <span class="h-0.5 w-8 bg-current"></span>
            <span class="h-0.5 w-8 bg-current"></span>
        </button>

        <nav class="hidden items-center gap-7 pt-2 md:flex" aria-label="Akun">
            @include('layouts.akun')
        </nav>
    </header>

    <dialog id="menu" class="laci" aria-label="Menu">
        <div class="flex min-h-full flex-col">
            <button type="button" data-tutup aria-label="Tutup menu" class="ml-auto size-11 text-4xl leading-none">&times;</button>

            <nav class="struk mx-auto mt-4 flex w-full max-w-72 flex-col items-center gap-7 bg-white pt-12 text-xl" aria-label="Utama">
                <a href="{{ route('home') }}" @class(['hover:underline', 'underline' => request()->routeIs('home')])>Beranda</a>
                <a href="{{ route('makanan.index') }}" @class(['hover:underline', 'underline' => request()->routeIs('makanan.index', 'makanan.show')])>Makanan</a>
                <a href="{{ route('toko.index') }}" @class(['hover:underline', 'underline' => request()->routeIs('toko.index', 'toko.show')])>Toko</a>
                @include('layouts.akun')
            </nav>

            @auth
                <p class="mt-auto pt-10 text-center text-base">Masuk sebagai {{ auth()->user()->name }}</p>
            @endauth
        </div>
    </dialog>

    @if (session('ok'))
        <p role="status" class="pesan">{{ session('ok') }}</p>
    @endif
    @if (session('error'))
        <p role="alert" class="pesan bg-rose">{{ session('error') }}</p>
    @endif

    <main id="isi" class="grow">
        @yield('content')
    </main>

    @include('layouts.footer')
</body>
</html>
````

</details>

**2.12 `resources/views/layouts/footer.blade.php`** (Layout, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
<footer data-tone="light" class="lekuk relative mt-28 bg-pink">
    <div class="grid gap-14 px-5 pb-10 pt-28 sm:px-16 lg:grid-cols-[1fr_1.1fr]">
        <div class="max-w-md">
            @guest
                <h2 class="judul">Punya kios di kantin?</h2>
                <p class="mt-6">Daftarkan toko, pasang makanan yang masih tersedia hari ini, dan terima pesanan dari mahasiswa.</p>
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
            <p class="font-script text-[17vw] leading-none sm:text-[15vw] tracking-normal lg:text-[8.6vw]" aria-hidden="true">KantinHemat.</p>
        </div>
    </div>

    <p class="bg-rose px-5 py-2.5 text-base sm:px-16">&copy; {{ now()->year }} KantinHemat. Proyek mahasiswa, dibuat untuk tugas kuliah.</p>
</footer>
````

</details>

**2.13 `resources/views/components/dua-panel.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
{{-- Kartu dua warna untuk halaman masuk dan daftar --}}
@props(['judul'])

<section class="pt-36">
    <h1 class="judul px-5 text-center">{{ $judul }}</h1>
    <div data-tone="light" class="mx-4 mt-12 grid max-w-5xl md:grid-cols-[1fr_1.6fr] sm:mx-10 lg:mx-auto">
        <div class="relative bg-white p-8 sm:p-12">
            {{ $samping }}
            <span class="absolute right-0 top-1/2 hidden h-28 w-14 -translate-y-1/2 rounded-l-full bg-pink md:block" aria-hidden="true"></span>
        </div>
        <div class="bg-pink p-8 sm:p-14">{{ $slot }}</div>
    </div>
</section>
````

</details>

**2.14 `resources/views/components/galat.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@props(['nama'])
@error($nama)<span class="galat" role="alert">{{ $message }}</span>@enderror
````

</details>

**2.15 `resources/views/components/kartu-makanan.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
{{-- Kartu makanan. bentuk="bulat" untuk homepage, bentuk="kotak" untuk katalog. --}}
@props(['makanan', 'bentuk' => 'kotak', 'toko' => true])

<a href="{{ route('makanan.show', $makanan) }}" class="group block text-center">
    <div @class([
        'overflow-hidden bg-rose',
        'mx-auto aspect-square w-full max-w-60 rounded-full' => $bentuk === 'bulat',
        'potong aspect-4/3 w-full' => $bentuk === 'kotak',
    ])>
        @if ($makanan->foto_url)
            <img src="{{ $makanan->foto_url }}" alt="{{ $makanan->nama_makanan }}" width="1200" height="900" loading="lazy"
                @class(['h-full w-full object-cover transition duration-500 group-hover:scale-105', 'grayscale' => $makanan->stok < 1])>
        @else
            <span class="flex h-full items-center justify-center text-navy">Belum ada foto</span>
        @endif
    </div>

    <h3 class="mt-5 text-xl leading-tight group-hover:underline">{{ $makanan->nama_makanan }}</h3>

    @if ($toko)
        <p class="mt-1 text-base opacity-85">{{ $makanan->toko->nama_toko }}</p>
    @endif

    <p class="mt-2 flex flex-wrap items-baseline justify-center gap-x-3">
        <span class="harga">@rupiah($makanan->harga_diskon)</span>
        @if ($makanan->harga_asli > $makanan->harga_diskon)
            <s class="text-base opacity-75"><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
        @endif
    </p>

    <p class="mt-1 text-base">
        @if ($makanan->stok > 0)
            <span class="inline-block">Sisa {{ $makanan->stok }},</span>
            <span class="inline-block">ambil sebelum {{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</span>
        @else
            <strong>Stok habis</strong>
        @endif
    </p>
</a>
````

</details>

**2.16 `resources/views/components/kelola.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
{{-- Kerangka halaman kelola untuk penjual dan mahasiswa --}}
@props(['judul', 'keterangan' => null])

<section class="pt-36">
    <div class="flex flex-wrap items-end justify-between gap-6 px-5 sm:px-16">
        <div>
            <h1 class="judul">{{ $judul }}</h1>
            @if ($keterangan)<p class="mt-3">{{ $keterangan }}</p>@endif
        </div>
        {{ $aksi ?? '' }}
    </div>
    <div data-tone="light" {{ $attributes->class('panel mt-10 bg-white p-5 sm:p-10') }}>
        {{ $slot }}
    </div>
</section>
````

</details>

**2.17 `resources/views/components/konfirmasi.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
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
````

</details>

**2.18 `resources/views/components/paginasi.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@if ($paginator->hasPages())
    <nav class="mt-14 flex items-center justify-center gap-6" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span class="opacity-50">Sebelumnya</span>
        @else
            <a class="tautan" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
        @endif

        <span>{{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="tautan" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
        @else
            <span class="opacity-50">Berikutnya</span>
        @endif
    </nav>
@endif
````

</details>

**2.19 `resources/views/auth/login.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<x-dua-panel judul="Selamat datang lagi">
    <x-slot:samping>
        <h2 class="judul-kecil">Belum punya akun?</h2>
        <p class="mt-5">Daftar sebagai mahasiswa untuk memesan, atau sebagai penjual untuk membuka toko.</p>
        <a href="{{ route('register') }}" class="tautan mt-6 inline-block">Buat akun</a>
    </x-slot:samping>

    <form method="post" action="{{ route('login') }}" class="space-y-7">
        @csrf
        <label class="block">Email
            <input class="field" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            <x-galat nama="email" />
        </label>
        <label class="block">Kata sandi
            <input class="field" type="password" name="password" autocomplete="current-password" required>
            <x-galat nama="password" />
        </label>
        <label class="flex items-center gap-3"><input type="checkbox" name="remember" value="1" class="size-5 accent-navy"> Ingat saya</label>
        <button class="btn">Masuk</button>
    </form>
</x-dua-panel>
@endsection
````

</details>

**2.20 `resources/views/auth/register.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
@php($peran = old('role', request('peran') === 'penjual' ? 'penjual' : 'mahasiswa'))
<x-dua-panel judul="Buat akun">
    <x-slot:samping>
        <h2 class="judul-kecil">Sudah punya akun?</h2>
        <p class="mt-5">Masuk untuk melihat pesanan atau mengelola toko.</p>
        <a href="{{ route('login') }}" class="tautan mt-6 inline-block">Masuk</a>
    </x-slot:samping>

    <form method="post" action="{{ route('register') }}" class="space-y-7">
        @csrf
        <fieldset>
            <legend>Daftar sebagai</legend>
            <div class="mt-3 flex flex-wrap gap-x-8 gap-y-3">
                @foreach (['mahasiswa' => 'Mahasiswa, ingin memesan', 'penjual' => 'Penjual, ingin berjualan'] as $nilai => $label)
                    <label class="flex items-center gap-3"><input type="radio" name="role" value="{{ $nilai }}" class="size-5 accent-navy" @checked($peran === $nilai)> {{ $label }}</label>
                @endforeach
            </div>
            <x-galat nama="role" />
        </fieldset>
        <label class="block">Nama
            <input class="field" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required>
            <x-galat nama="name" />
        </label>
        <label class="block">Email
            <input class="field" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            <x-galat nama="email" />
        </label>
        <div class="grid gap-7 sm:grid-cols-2">
            <label class="block">Kata sandi, minimal 8 karakter
                <input class="field" type="password" name="password" minlength="8" autocomplete="new-password" required>
                <x-galat nama="password" />
            </label>
            <label class="block">Ulangi kata sandi
                <input class="field" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
            </label>
        </div>
        <button class="btn">Buat akun</button>
    </form>
</x-dua-panel>
@endsection
````

</details>

**2.21 `resources/views/home.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Makanan kantin, harga hemat')

@section('content')

{{-- 1. Hero --}}
<section class="relative pt-24 sm:pt-20">
    <h1 class="judul-hero relative z-10 whitespace-nowrap text-center">KantinHemat.</h1>

    <div class="relative mx-4 -mt-[6vw] sm:mx-10">
        <img
            src="{{ asset('images/hero/hero-1920.webp') }}"
            srcset="{{ asset('images/hero/hero-960.webp') }} 960w, {{ asset('images/hero/hero-1920.webp') }} 1920w"
            sizes="(min-width: 640px) calc(100vw - 5rem), 100vw"
            alt="Meja penuh hidangan dilihat dari atas: mi kuah, lumpia, salad, dan nasi"
            width="1920" height="1080" fetchpriority="high"
            class="potong aspect-4/5 w-full object-cover sm:aspect-video"
        >
        <a href="{{ route('makanan.index') }}" class="btn-miring absolute -bottom-6 right-6 z-10 sm:right-[8%]">Lihat makanan</a>
    </div>
</section>

{{-- 2. Tentang --}}
<section class="relative overflow-x-clip px-5 py-36 sm:py-44">
    <img src="{{ asset('images/hero/mangkuk-1.webp') }}" alt="" width="760" height="760" loading="lazy"
        class="absolute -left-24 top-20 w-52 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)] sm:w-72 lg:-left-28 lg:top-28 lg:w-80 xl:-left-16 xl:w-96">
    <img src="{{ asset('images/hero/mangkuk-2.webp') }}" alt="" width="760" height="760" loading="lazy"
        class="absolute -right-24 bottom-6 w-48 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)] sm:w-64 lg:bottom-10 lg:w-72 xl:-right-14 xl:w-88">

    <div class="relative mx-auto max-w-xl pb-32 pt-44 text-center sm:pb-40 sm:pt-56 lg:py-0">
        <h2 class="judul">Masih enak,<br>lebih hemat</h2>
        <p class="mt-10">KantinHemat mempertemukan mahasiswa dengan makanan kantin yang masih tersedia hari ini. Harganya dipotong, stoknya terlihat, dan makanannya diambil langsung di kios sebelum batas jamnya.</p>
        <a href="#cara-pesan" class="mt-10 inline-block tracking-[.14em] hover:underline">Cara pesan &gt;</a>
    </div>
</section>

{{-- 3. Unggulan --}}
@if ($unggulan->isNotEmpty())
    <section data-tone="light" class="panel lekuk bg-pink px-5 pb-28 pt-28 sm:px-12">
        <div class="mx-auto max-w-3xl text-center">
            <h2 class="judul">Paling hemat hari ini</h2>
            <p class="mt-7">Potongan harga terbesar yang stoknya masih ada.</p>
        </div>

        <div class="mx-auto mt-16 grid max-w-6xl grid-cols-2 gap-x-5 gap-y-12 lg:grid-cols-4 lg:gap-x-12">
            @foreach ($unggulan as $makanan)
                <x-kartu-makanan :makanan="$makanan" bentuk="bulat" />
            @endforeach
        </div>

        <a href="{{ route('makanan.index') }}" class="btn-miring absolute -bottom-7 left-1/2 -ml-32 w-64">Semua makanan</a>
    </section>
@endif

{{-- 4. Kategori --}}
@if ($kategoris->isNotEmpty())
    <section class="mx-auto max-w-5xl px-5 py-40 text-center">
        <h2 class="judul">Mau makan apa?</h2>
        <ul class="mt-14 flex flex-wrap justify-center gap-x-10 gap-y-4 text-4xl sm:text-6xl">
            @foreach ($kategoris as $kategori)
                <li>
                    <a href="{{ route('makanan.index', ['kategori_id' => $kategori->id]) }}" class="decoration-2 underline-offset-8 transition-colors hover:text-pink hover:underline">
                        {{ $kategori->nama_kategori }}<sup class="ml-1 text-lg">{{ $kategori->makanans_count }}</sup>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- 5. Katalog pilihan --}}
<section class="px-5 sm:px-10">
    <h2 class="judul text-center text-pink">Baru di katalog</h2>
    @if ($pilihan->isNotEmpty())
        <div class="mx-auto mt-16 grid max-w-7xl grid-cols-2 gap-x-5 gap-y-14 lg:grid-cols-4 lg:gap-x-8">
            @foreach ($pilihan as $makanan)
                <x-kartu-makanan :makanan="$makanan" />
            @endforeach
        </div>
    @else
        <p class="mt-10 text-center">Belum ada makanan lain hari ini. Coba lihat lagi nanti.</p>
    @endif
</section>

{{-- 6. Cara pesan --}}
<section id="cara-pesan" data-tone="light" class="panel lekuk mt-40 bg-white px-6 pb-20 pt-28 sm:px-12">
    <h2 class="judul text-center">Cara pesan</h2>
    <ol class="mx-auto mt-14 grid max-w-6xl gap-10 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Pilih makanan', 'Cari di katalog, lalu cek harga, sisa stok, dan batas jam pengambilan.'],
            ['Tentukan jumlah', 'Total harga dihitung otomatis. Periksa lagi sebelum mengirim pesanan.'],
            ['Tunggu disiapkan', 'Penjual mengubah status menjadi siap diambil saat makananmu sudah ada.'],
            ['Ambil di kios', 'Datang sebelum batas jam, bayar di kios, dan pesanan selesai.'],
        ] as $i => [$judul, $isi])
            <li>
                <span class="judul-kecil text-5xl" aria-hidden="true">{{ $i + 1 }}</span>
                <h3 class="mt-4 text-xl font-bold">{{ $judul }}</h3>
                <p class="mt-2">{{ $isi }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- 7. Galeri --}}
<section class="pt-36" data-galeri>
    <h2 class="judul text-center">Dari dapur kantin</h2>
    <div class="relative mt-14">
        <ul class="galeri flex gap-6 overflow-x-auto px-4 sm:px-10" tabindex="0" aria-label="Galeri foto makanan">
            @foreach (config('galeri') as [$berkas, $keterangan, $lebar, $tinggi])
                <li class="shrink-0 snap-center">
                    <img src="{{ asset("images/gallery/{$berkas}.webp") }}" alt="{{ $keterangan }}" width="{{ $lebar }}" height="{{ $tinggi }}" loading="lazy" class="h-64 w-auto sm:h-80">
                </li>
            @endforeach
        </ul>
        <button type="button" data-arah="-1" aria-label="Foto sebelumnya" class="absolute left-6 top-1/2 size-12 -translate-y-1/2 rounded-full bg-navy text-2xl leading-none sm:left-14">&lsaquo;</button>
        <button type="button" data-arah="1" aria-label="Foto berikutnya" class="absolute right-6 top-1/2 size-12 -translate-y-1/2 rounded-full bg-navy text-2xl leading-none sm:right-14">&rsaquo;</button>
    </div>
</section>

@endsection
````

</details>

**2.22 `resources/views/makanan/form.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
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
````

</details>

**2.23 `resources/views/makanan/index.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Katalog makanan')

@section('content')
<section class="px-5 pt-36 sm:px-10">
    <div class="mx-auto max-w-xl text-center">
        <h1 class="judul">Makanan hari ini</h1>
        <p class="mt-6">Pesan di sini, lalu ambil di kios sebelum batas jamnya.</p>
    </div>

    <form method="get" action="{{ route('makanan.index') }}" class="mx-auto mt-12 grid max-w-4xl items-end gap-6 sm:grid-cols-[1fr_14rem_auto]">
        <label class="block">Cari makanan
            <input class="field" type="search" name="q" value="{{ $q }}" maxlength="100">
        </label>
        <label class="block">Kategori
            <select class="field" name="kategori_id">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected($kategori_id == $kategori->id)>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn-garis">Cari</button>
    </form>

    <p class="mt-14 text-center">
        {{ $makanans->total() }} makanan
        @if ($q !== '' || $kategori_id)
            ditemukan. <a href="{{ route('makanan.index') }}" class="tautan">Tampilkan semua</a>
        @endif
    </p>

    @if ($makanans->isNotEmpty())
        <div class="mx-auto mt-10 grid max-w-7xl grid-cols-2 gap-x-5 gap-y-16 lg:grid-cols-4 lg:gap-x-8">
            @foreach ($makanans as $makanan)
                <x-kartu-makanan :makanan="$makanan" />
            @endforeach
        </div>
    @else
        <p class="mt-4 text-center">Coba kata lain atau pilih kategori yang berbeda.</p>
    @endif

    {{ $makanans->links() }}
</section>
@endsection
````

</details>

**2.24 `resources/views/makanan/mine.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Makanan saya')

@section('content')
<x-kelola judul="Makanan saya" :keterangan="$toko->nama_toko">
    <x-slot:aksi><a href="{{ route('makanan.create') }}" class="btn-miring">Tambah makanan</a></x-slot:aksi>

    <ul class="divide-y divide-navy/30">
        @forelse ($makanans as $makanan)
            <li class="grid items-center gap-x-6 gap-y-3 py-5 first:pt-0 last:pb-0 sm:grid-cols-[8rem_1fr_auto]">
                @if ($makanan->foto_url)
                    <img src="{{ $makanan->foto_url }}" alt="" width="1200" height="900" loading="lazy" class="aspect-4/3 w-32 object-cover">
                @else
                    <span class="flex aspect-4/3 w-32 items-center justify-center bg-pink text-base">Belum ada foto</span>
                @endif
                <div>
                    <h2 class="text-xl font-bold">{{ $makanan->nama_makanan }}</h2>
                    <p>{{ $makanan->kategori->nama_kategori }}, ambil sebelum {{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</p>
                    <p>@rupiah($makanan->harga_diskon) <s class="text-base">@rupiah($makanan->harga_asli)</s>, {{ $makanan->stok > 0 ? 'stok '.$makanan->stok : 'stok habis' }}</p>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('makanan.edit', $makanan) }}" class="btn-garis">Ubah</a>
                    <x-konfirmasi :id="'hapus-'.$makanan->id" :action="route('makanan.destroy', $makanan)" :judul="'Hapus '.$makanan->nama_makanan.'?'">
                        <p>Makanan ini tidak akan tampil lagi di katalog.</p>
                    </x-konfirmasi>
                </div>
            </li>
        @empty
            <li>Belum ada makanan. Tambahkan makanan pertama supaya mahasiswa bisa memesan.</li>
        @endforelse
    </ul>
</x-kelola>
<div class="px-5">{{ $makanans->links() }}</div>
@endsection
````

</details>

**2.25 `resources/views/makanan/show.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', $makanan->nama_makanan)

@section('content')
<section class="pt-32">
    <div class="px-5 sm:px-16"><a href="{{ route('makanan.index') }}" class="tautan">&lt; Semua makanan</a></div>

    <div data-tone="light" class="panel mt-8 grid bg-white lg:grid-cols-[1.15fr_1fr]">
        <div class="p-5 sm:p-10">
            @if ($makanan->foto_url)
                <img src="{{ $makanan->foto_url }}" alt="{{ $makanan->nama_makanan }}" width="1200" height="900" class="potong aspect-4/3 w-full object-cover">
            @else
                <div class="potong flex aspect-4/3 items-center justify-center bg-pink">Belum ada foto</div>
            @endif

            <div class="mt-9 grid gap-8 sm:grid-cols-2">
                <div>
                    <h2 class="judul-kecil">Deskripsi</h2>
                    <p class="mt-3 whitespace-pre-line">{{ $makanan->deskripsi ?: 'Penjual belum menulis deskripsi.' }}</p>
                </div>
                <div>
                    <h2 class="judul-kecil">Ambil di</h2>
                    <p class="mt-3">
                        <a href="{{ route('toko.show', $makanan->toko) }}" class="tautan font-bold">{{ $makanan->toko->nama_toko }}</a><br>
                        {{ $makanan->toko->alamat }}<br>
                        Buka {{ $makanan->toko->jam_buka }}<br>
                        {{ $makanan->toko->kontak }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-pink p-6 sm:p-12">
            <p>{{ $makanan->kategori->nama_kategori }}</p>
            <h1 class="judul mt-3">{{ $makanan->nama_makanan }}</h1>

            <p class="mt-8 flex flex-wrap items-baseline gap-x-5">
                <span class="harga text-5xl">@rupiah($makanan->harga_diskon)</span>
                @if ($makanan->harga_asli > $makanan->harga_diskon)
                    <s class="text-xl"><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
                @endif
            </p>
            @if ($makanan->harga_asli > $makanan->harga_diskon)
                <p class="mt-2">Hemat @rupiah($makanan->harga_asli - $makanan->harga_diskon) per porsi</p>
            @endif

            <dl class="mt-8 grid grid-cols-2 border-y border-navy py-5">
                <div><dt class="text-base">Sisa stok</dt><dd class="text-2xl font-bold">{{ $makanan->stok > 0 ? $makanan->stok : 'Habis' }}</dd></div>
                <div><dt class="text-base">Ambil sebelum</dt><dd class="text-2xl font-bold">{{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</dd></div>
            </dl>

            @includeIf('pesanan.form')
        </div>
    </div>
</section>
@endsection
````

</details>

**2.26 `resources/views/toko/form.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', $toko ? 'Toko saya' : 'Daftarkan toko')

@section('content')
<x-kelola :judul="$toko ? 'Toko saya' : 'Daftarkan toko'" :keterangan="$toko ? null : 'Isi data toko dulu, setelah itu kamu bisa menambah makanan.'">
    @if ($toko)
        <x-slot:aksi><a href="{{ route('toko.show', $toko) }}" class="tautan">Lihat halaman toko</a></x-slot:aksi>
    @endif

    <form method="post" action="{{ route('toko.saya') }}" enctype="multipart/form-data" class="mx-auto grid max-w-3xl gap-x-10 gap-y-7 sm:grid-cols-2">
        @csrf
        @foreach (['nama_toko' => 'Nama toko', 'alamat' => 'Alamat atau nomor kios', 'kontak' => 'Nomor kontak', 'jam_buka' => 'Jam buka, contoh 08.00-20.00'] as $name => $label)
            <label class="block">{{ $label }}
                <input class="field" name="{{ $name }}" value="{{ old($name, $toko?->$name) }}" required>
                <x-galat :nama="$name" />
            </label>
        @endforeach

        <div class="flex flex-wrap items-end gap-6 sm:col-span-2">
            @if ($toko?->foto_url)
                <img src="{{ $toko->foto_url }}" alt="Foto saat ini" class="aspect-4/3 w-40 object-cover">
            @endif
            <label class="block grow">{{ $toko?->foto ? 'Ganti foto' : 'Foto toko' }} (JPG, PNG, atau WebP, maksimal 2 MB)
                <input class="field" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                <x-galat nama="foto" />
            </label>
        </div>

        <div class="sm:col-span-2"><button class="btn">{{ $toko ? 'Simpan perubahan' : 'Daftarkan toko' }}</button></div>
    </form>

    @if ($toko)
        <div class="mx-auto mt-12 max-w-3xl border-t border-navy/30 pt-6">
            <x-konfirmasi id="hapus-toko" :action="route('toko.saya')" tombol="Hapus toko" :judul="'Hapus '.$toko->nama_toko.'?'">
                <p>Toko dan semua makanannya tidak akan tampil lagi. Kamu bisa mendaftarkannya kembali nanti.</p>
            </x-konfirmasi>
        </div>
    @endif
</x-kelola>
@endsection
````

</details>

**2.27 `resources/views/toko/index.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Toko')

@section('content')
<section class="px-5 pt-36 sm:px-10">
    <div class="mx-auto max-w-xl text-center">
        <h1 class="judul">Toko di kantin</h1>
        <form method="get" action="{{ route('toko.index') }}" class="mt-10 flex items-end gap-5 text-left">
            <label class="block grow">Cari nama toko
                <input class="field" type="search" name="q" value="{{ $q }}" maxlength="100">
            </label>
            <button class="btn-garis">Cari</button>
        </form>
    </div>

    <div class="mx-auto mt-16 grid max-w-7xl gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($tokos as $toko)
            <a href="{{ route('toko.show', $toko) }}" class="group block text-center">
                <div class="potong aspect-4/3 overflow-hidden bg-rose">
                    @if ($toko->foto_url)
                        <img src="{{ $toko->foto_url }}" alt="" width="1200" height="900" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    @else
                        <span class="flex h-full items-center justify-center text-navy">Belum ada foto</span>
                    @endif
                </div>
                <h2 class="judul-kecil mt-6 text-pink">{{ $toko->nama_toko }}</h2>
                <p class="mt-2">{{ $toko->alamat }}</p>
                <p>{{ $toko->makanans_count }} makanan</p>
            </a>
        @empty
            <p class="text-center sm:col-span-2 lg:col-span-3">Belum ada toko yang cocok.</p>
        @endforelse
    </div>

    {{ $tokos->links() }}
</section>
@endsection
````

</details>

**2.28 `resources/views/toko/show.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', $toko->nama_toko)

@section('content')
<section class="px-5 pt-36 text-center sm:px-10">
    <h1 class="judul">{{ $toko->nama_toko }}</h1>
    <p class="mt-6">{{ $toko->alamat }}<br>Buka {{ $toko->jam_buka }}<br>{{ $toko->kontak }}</p>

    <h2 class="judul-kecil mt-20 text-pink">Makanan di toko ini</h2>
    <div class="mx-auto mt-12 grid max-w-7xl grid-cols-2 gap-x-5 gap-y-16 lg:grid-cols-4 lg:gap-x-8">
        @foreach ($makanans as $makanan)
            <x-kartu-makanan :makanan="$makanan" :toko="false" />
        @endforeach
    </div>
    @if ($makanans->isEmpty())
        <p>Toko ini belum memasang makanan.</p>
    @endif

    {{ $makanans->links() }}
</section>
@endsection
````

</details>

**2.29 `tests/Feature/TampilanTest.php`** (Test, Test, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace Tests\Feature;

use App\Models\Makanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TampilanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_beranda_tetap_terbuka_tanpa_data(): void
    {
        $this->get('/')->assertOk()->assertSee('Cara pesan');
    }

    public function test_beranda_hanya_menampilkan_makanan_yang_tersedia(): void
    {
        $this->seed();

        // Stok Rice Bowl pada data contoh adalah 0.
        $this->get('/')->assertOk()->assertSee('Nasi Ayam Bakar')->assertDontSee('Rice Bowl Sambal Matah');
    }

    public function test_semua_foto_bawaan_ada_di_proyek(): void
    {
        $this->seed();

        foreach (Makanan::pluck('foto') as $foto) {
            $this->assertFileExists(public_path($foto));
        }
        foreach (config('galeri') as [$berkas]) {
            $this->assertFileExists(public_path("images/gallery/{$berkas}.webp"));
        }
    }

    public function test_halaman_kelola_terbuka_untuk_penjual(): void
    {
        $this->seed();
        $penjual = User::where('email', 'penjual1@kantinhemat.test')->first();
        $makanan = $penjual->toko->makanans()->first();

        $this->actingAs($penjual);
        foreach (['/toko-saya', '/makanan-saya', '/makanan-saya/create', "/makanan-saya/{$makanan->id}/edit"] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
````

</details>

### Kode Langkah 3: Pesanan dan dashboard

**3.1 `config/database.php`** (Konfigurasi, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -39,5 +39,5 @@
             'prefix' => '',
             'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
-            'busy_timeout' => null,
+            'busy_timeout' => 5000,
             'journal_mode' => null,
             'synchronous' => null,
````

</details>

**3.2 `database/migrations/2026_12_24_000000_create_pesanans_table.php`** (Migration, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            // Token unik dari form, supaya form yang terkirim dua kali tidak membuat dua pesanan.
            $table->uuid('token')->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('makanan_id')->constrained('makanans')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            // Harga dicatat saat memesan, jadi riwayat tidak berubah ketika penjual mengganti harga.
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('total_harga', 14, 2);
            $table->string('status', 20)->default('menunggu')->index();
            // Diisi saat makanan diserahkan.
            $table->dateTime('waktu_ambil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
````

</details>

**3.3 `app/Enums/StatusPesanan.php`** (Enum, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Enums;

enum StatusPesanan: string
{
    case Menunggu = 'menunggu';
    case SiapDiambil = 'siap_diambil';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu',
            self::SiapDiambil => 'Siap diambil',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    // Pesanan aktif masih memegang stok dan belum diserahkan.
    public function aktif(): bool
    {
        return in_array($this, [self::Menunggu, self::SiapDiambil], true);
    }

    /** @return list<self> Status berikutnya yang boleh dipilih menurut peran pengguna. */
    public function tujuan(string $peran): array
    {
        return match (true) {
            $peran === 'penjual' && $this === self::Menunggu => [self::SiapDiambil, self::Dibatalkan],
            $peran === 'penjual' && $this === self::SiapDiambil => [self::Selesai, self::Dibatalkan],
            $peran === 'mahasiswa' && $this === self::Menunggu => [self::Dibatalkan],
            default => [],
        };
    }
}
````

</details>

**3.4 `app/Models/Makanan.php`** (Model, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -45,4 +45,15 @@ public function toko()
     }
 
+    // Benar bila jam sekarang sudah melewati batas pengambilan hari ini.
+    public function lewatBatasAmbil(): bool
+    {
+        return now()->format('H:i') > substr($this->batas_jam_ambil, 0, 5);
+    }
+
+    public function pesanans()
+    {
+        return $this->hasMany(Pesanan::class);
+    }
+
     public function kategori()
     {
````

</details>

**3.5 `app/Models/Pesanan.php`** (Model, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Models;

use App\Enums\StatusPesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $fillable = [
        'token',
        'user_id',
        'makanan_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'status',
        'waktu_ambil',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'status' => StatusPesanan::class,
        'waktu_ambil' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Riwayat tetap terbaca walaupun makanannya sudah dihapus penjual.
    public function makanan()
    {
        return $this->belongsTo(Makanan::class)->withTrashed();
    }

    public function scopeAktif(Builder $query): void
    {
        $query->whereIn('status', [StatusPesanan::Menunggu, StatusPesanan::SiapDiambil]);
    }

    public function scopeUntukToko(Builder $query, Toko $toko): void
    {
        $query->whereHas('makanan', fn ($makanan) => $makanan->where('toko_id', $toko->id));
    }

    public function getNomorAttribute(): string
    {
        return 'KH-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
````

</details>

**3.6 `app/Models/User.php`** (Model, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -20,4 +20,6 @@ class User extends Authenticatable
     public function toko() { return $this->hasOne(Toko::class); }
 
+    public function pesanans() { return $this->hasMany(Pesanan::class); }
+
     /**
      * Get the attributes that should be cast.
````

</details>

**3.7 `app/Services/LayananPesanan.php`** (Service, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Services;

use App\Enums\StatusPesanan;
use App\Models\Makanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya tempat yang mengubah stok karena pesanan.
 */
class LayananPesanan
{
    public function buat(User $pembeli, int $makananId, int $jumlah, string $token): Pesanan
    {
        return DB::transaction(function () use ($pembeli, $makananId, $jumlah, $token) {
            // Baris makanan dikunci, jadi dua pembeli tidak memakai stok yang sama.
            // Diawali perintah tulis supaya SQLite ikut mengantre, bukan gagal karena terkunci.
            Makanan::whereKey($makananId)->touch();
            $makanan = Makanan::whereHas('toko')->lockForUpdate()->findOrFail($makananId);

            // Form yang sama terkirim lagi: kembalikan pesanan yang sudah ada.
            if ($lama = Pesanan::where('token', $token)->first()) {
                abort_unless($lama->user_id === $pembeli->id, 409);

                return $lama;
            }

            if ($makanan->lewatBatasAmbil()) {
                throw ValidationException::withMessages(['jumlah' => 'Batas jam pengambilan makanan ini sudah lewat.']);
            }

            // Pengurangan bersyarat ini menjamin stok tidak pernah negatif.
            $berkurang = Makanan::whereKey($makanan->id)->where('stok', '>=', $jumlah)->decrement('stok', $jumlah);

            if ($berkurang === 0) {
                throw ValidationException::withMessages([
                    'jumlah' => $makanan->stok > 0 ? "Stok tidak cukup. Sisa {$makanan->stok} porsi." : 'Stok makanan ini sudah habis.',
                ]);
            }

            return Pesanan::create([
                'token' => $token,
                'user_id' => $pembeli->id,
                'makanan_id' => $makanan->id,
                'jumlah' => $jumlah,
                'harga_satuan' => $makanan->harga_diskon,
                'total_harga' => $makanan->harga_diskon * $jumlah,
                'status' => StatusPesanan::Menunggu,
            ]);
        }, 3);
    }

    public function ubahStatus(Pesanan $pesanan, StatusPesanan $tujuan, string $peran): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $tujuan, $peran) {
            Pesanan::whereKey($pesanan->id)->touch();
            $pesanan = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
            $asal = $pesanan->status;

            if (! in_array($tujuan, $asal->tujuan($peran), true)) {
                throw ValidationException::withMessages([
                    'status' => "Pesanan berstatus {$asal->label()} tidak bisa diubah menjadi {$tujuan->label()}.",
                ]);
            }

            // Hanya berhasil bila status belum diubah permintaan lain, jadi stok kembali tepat satu kali.
            $berubah = Pesanan::whereKey($pesanan->id)->where('status', $asal)->update([
                'status' => $tujuan,
                'waktu_ambil' => $tujuan === StatusPesanan::Selesai ? now() : null,
            ]);

            if ($berubah === 1 && $tujuan === StatusPesanan::Dibatalkan) {
                Makanan::withTrashed()->whereKey($pesanan->makanan_id)->increment('stok', $pesanan->jumlah);
            }

            return $pesanan->refresh();
        }, 3);
    }
}
````

</details>

**3.8 `app/Http/Controllers/AuthController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -29,9 +29,13 @@ public function logout(Request $request) {
         $request->session()->invalidate();
         $request->session()->regenerateToken();
-        return redirect()->route('toko.index')->with('ok', 'Anda sudah keluar.');
+        return redirect()->route('home')->with('ok', 'Kamu sudah keluar.');
     }
     private function home(string $message) {
-        $route = Auth::user()->role === 'penjual' ? 'toko.saya' : 'toko.index';
-        return redirect()->route($route)->with('ok', $message);
+        $user = Auth::user();
+        if ($user->role === 'penjual') {
+            return redirect()->route($user->toko ? 'dasbor' : 'toko.saya')->with('ok', $message);
+        }
+        // Mahasiswa kembali ke halaman yang tadi ingin dibuka, misalnya form pesanan.
+        return redirect()->intended(route('makanan.index'))->with('ok', $message);
     }
 }
````

</details>

**3.9 `app/Http/Controllers/DasborController.php`** (Controller, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class DasborController extends Controller
{
    // Dashboard mahasiswa: profil dan ringkasan pesanan
    public function mahasiswa(Request $request)
    {
        $user = $request->user();

        return view('dasbor.mahasiswa', [
            'user' => $user,
            'aktif' => $user->pesanans()->aktif()->with(['makanan.toko' => fn ($toko) => $toko->withTrashed()])->latest('id')->get(),
            'selesai' => $user->pesanans()->where('status', StatusPesanan::Selesai)->count(),
        ]);
    }

    public function simpanProfil(Request $request)
    {
        $request->user()->update($request->validate(['name' => 'required|string|max:100']));

        return redirect()->route('akun')->with('ok', 'Profil disimpan.');
    }

    // Dashboard penjual: ringkasan toko, stok, dan pesanan
    public function penjual(Request $request)
    {
        $toko = $request->user()->toko;

        if (! $toko) {
            return redirect()->route('toko.saya')->with('error', 'Buat toko terlebih dahulu.');
        }

        $pesanan = fn () => Pesanan::untukToko($toko);

        return view('dasbor.penjual', [
            'toko' => $toko,
            'menunggu' => $pesanan()->where('status', StatusPesanan::Menunggu)->count(),
            'siap' => $pesanan()->where('status', StatusPesanan::SiapDiambil)->count(),
            'pendapatan' => $pesanan()->where('status', StatusPesanan::Selesai)->whereDate('waktu_ambil', today())->sum('total_harga'),
            'terbaru' => $pesanan()->aktif()->with(['makanan', 'user'])->oldest('id')->take(5)->get(),
            'menipis' => $toko->makanans()->where('stok', '<=', 3)->orderBy('stok')->get(),
        ]);
    }
}
````

</details>

**3.10 `app/Http/Controllers/MakananController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -151,4 +151,8 @@ public function destroy(Request $request, Makanan $makanan)
         $this->checkOwner($request, $makanan);
 
+        if ($makanan->pesanans()->aktif()->exists()) {
+            return back()->with('error', 'Makanan ini masih punya pesanan yang belum selesai.');
+        }
+
         $makanan->delete();
````

</details>

**3.11 `app/Http/Controllers/PesananController.php`** (Controller, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Makanan;
use App\Models\Pesanan;
use App\Services\LayananPesanan;
use Illuminate\Http\Request;

// Pesanan dari sisi mahasiswa
class PesananController extends Controller
{
    public function index(Request $request)
    {
        $pesanans = $request->user()->pesanans()
            ->with(['makanan.toko' => fn ($toko) => $toko->withTrashed()])
            ->latest('id')
            ->paginate(10);

        return view('pesanan.index', compact('pesanans'));
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id === $request->user()->id, 403);

        $pesanan->load(['makanan.toko' => fn ($toko) => $toko->withTrashed()]);

        return view('pesanan.show', compact('pesanan'));
    }

    // Tujuan tautan "Masuk untuk memesan": setelah login, kembali ke form pesanan.
    public function mulai(Makanan $makanan)
    {
        return redirect()->to(route('makanan.show', $makanan).'#pesan');
    }

    public function store(Request $request, Makanan $makanan, LayananPesanan $layanan)
    {
        // Harga dan total dari browser sengaja tidak dibaca.
        $data = $request->validate([
            'jumlah' => 'required|integer|min:1|max:100',
            'token' => 'required|uuid',
        ]);

        $pesanan = $layanan->buat($request->user(), $makanan->id, (int) $data['jumlah'], $data['token']);

        return redirect()->route('pesanan.show', $pesanan)->with('ok', 'Pesanan terkirim ke penjual.');
    }

    public function batal(Request $request, Pesanan $pesanan, LayananPesanan $layanan)
    {
        abort_unless($pesanan->user_id === $request->user()->id, 403);

        $layanan->ubahStatus($pesanan, StatusPesanan::Dibatalkan, 'mahasiswa');

        return redirect()->route('pesanan.show', $pesanan)->with('ok', 'Pesanan dibatalkan.');
    }
}
````

</details>

**3.12 `app/Http/Controllers/PesananMasukController.php`** (Controller, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers;

use App\Enums\StatusPesanan;
use App\Models\Pesanan;
use App\Services\LayananPesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Pesanan dari sisi penjual
class PesananMasukController extends Controller
{
    public function index(Request $request)
    {
        $toko = $request->user()->toko;

        if (! $toko) {
            return redirect()->route('toko.saya')->with('error', 'Buat toko terlebih dahulu.');
        }

        $status = StatusPesanan::tryFrom(is_string($request->query('status')) ? $request->query('status') : '');

        $pesanans = Pesanan::untukToko($toko)
            ->with(['makanan', 'user'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $jumlah = Pesanan::untukToko($toko)
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('pesanan.masuk', compact('toko', 'pesanans', 'status', 'jumlah'));
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        $this->cekPemilik($request, $pesanan);
        $pesanan->load(['makanan', 'user']);

        return view('pesanan.masuk-show', compact('pesanan'));
    }

    public function update(Request $request, Pesanan $pesanan, LayananPesanan $layanan)
    {
        $this->cekPemilik($request, $pesanan);

        $data = $request->validate(['status' => ['required', Rule::enum(StatusPesanan::class)]]);
        $pesanan = $layanan->ubahStatus($pesanan, StatusPesanan::from($data['status']), 'penjual');

        return back()->with('ok', "Pesanan {$pesanan->nomor}: {$pesanan->status->label()}.");
    }

    private function cekPemilik(Request $request, Pesanan $pesanan): void
    {
        $toko = $request->user()->toko;

        abort_unless($toko && $pesanan->makanan->toko_id === $toko->id, 403);
    }
}
````

</details>

**3.13 `app/Http/Controllers/TokoController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -3,4 +3,5 @@
 namespace App\Http\Controllers;
 
+use App\Models\Pesanan;
 use App\Models\Toko;
 use Illuminate\Http\Request;
@@ -70,5 +71,11 @@ public function save(Request $request)
     public function destroy(Request $request)
     {
-        $request->user()->toko()->firstOrFail()->delete();
+        $toko = $request->user()->toko()->firstOrFail();
+
+        if (Pesanan::untukToko($toko)->aktif()->exists()) {
+            return back()->with('error', 'Toko masih punya pesanan yang belum selesai.');
+        }
+
+        $toko->delete();
 
         return redirect()->route('toko.saya')->with('ok', 'Toko dihapus.');
````

</details>

**3.14 `routes/web.php`** (Route, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -2,5 +2,8 @@
 
 use App\Http\Controllers\AuthController;
+use App\Http\Controllers\DasborController;
 use App\Http\Controllers\HomeController;
+use App\Http\Controllers\PesananController;
+use App\Http\Controllers\PesananMasukController;
 use App\Http\Controllers\TokoController;
 use App\Http\Controllers\MakananController;
@@ -26,7 +29,26 @@
 Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
 
+// Fitur khusus mahasiswa
+Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
+    Route::get('/akun', [DasborController::class, 'mahasiswa'])->name('akun');
+    Route::put('/akun', [DasborController::class, 'simpanProfil'])->name('akun.simpan');
+
+    Route::get('/makanan/{makanan}/pesan', [PesananController::class, 'mulai'])->whereNumber('makanan')->name('pesanan.mulai');
+    Route::post('/makanan/{makanan}/pesan', [PesananController::class, 'store'])->whereNumber('makanan')->middleware('throttle:20,1')->name('pesanan.store');
+    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
+    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->whereNumber('pesanan')->name('pesanan.show');
+    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->whereNumber('pesanan')->name('pesanan.batal');
+});
+
 // Fitur khusus penjual
 Route::middleware(['auth', 'role:penjual'])->group(function () {
 
+    Route::get('/dasbor', [DasborController::class, 'penjual'])->name('dasbor');
+
+    // Pesanan masuk
+    Route::get('/pesanan-masuk', [PesananMasukController::class, 'index'])->name('pesanan-masuk.index');
+    Route::get('/pesanan-masuk/{pesanan}', [PesananMasukController::class, 'show'])->whereNumber('pesanan')->name('pesanan-masuk.show');
+    Route::patch('/pesanan-masuk/{pesanan}', [PesananMasukController::class, 'update'])->whereNumber('pesanan')->name('pesanan-masuk.update');
+
     // Kelola toko
     Route::get('/toko-saya', [TokoController::class, 'mine'])->name('toko.saya');
````

</details>

**3.15 `resources/views/layouts/akun.blade.php`** (Layout, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -4,6 +4,9 @@
 @else
     @if (auth()->user()->role === 'penjual')
-        <a href="{{ route('toko.saya') }}" class="hover:underline">Toko saya</a>
-        <a href="{{ route('makanan.saya') }}" class="hover:underline">Makanan saya</a>
+        <a href="{{ route('dasbor') }}" class="hover:underline">Dasbor</a>
+        <a href="{{ route('pesanan-masuk.index') }}" class="hover:underline">Pesanan masuk</a>
+    @else
+        <a href="{{ route('pesanan.index') }}" class="hover:underline">Pesanan saya</a>
+        <a href="{{ route('akun') }}" class="hover:underline">Akun</a>
     @endif
     <form method="post" action="{{ route('logout') }}">
````

</details>

**3.16 `resources/views/components/kelola.blade.php`** (Komponen, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -10,4 +10,13 @@
         {{ $aksi ?? '' }}
     </div>
+
+    @if (auth()->user()?->role === 'penjual' && auth()->user()->toko)
+        <nav class="mt-8 flex gap-7 overflow-x-auto px-5 pb-1 sm:px-16" aria-label="Kelola">
+            @foreach (['dasbor' => 'Dasbor', 'pesanan-masuk.index' => 'Pesanan masuk', 'makanan.saya' => 'Makanan saya', 'toko.saya' => 'Toko saya'] as $rute => $label)
+                <a href="{{ route($rute) }}" @class(['whitespace-nowrap underline-offset-4 hover:underline', 'underline decoration-2' => request()->routeIs($rute)])>{{ $label }}</a>
+            @endforeach
+        </nav>
+    @endif
+
     <div data-tone="light" {{ $attributes->class('panel mt-10 bg-white p-5 sm:p-10') }}>
         {{ $slot }}
````

</details>

**3.17 `resources/views/components/status.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@props(['status'])
<span @class([
    'lencana',
    'bg-rose' => $status->value === 'menunggu',
    'bg-navy text-white' => $status->value === 'siap_diambil',
    'bg-white text-navy' => $status->value === 'selesai',
    'bg-white text-navy line-through' => $status->value === 'dibatalkan',
])>{{ $status->label() }}</span>
````

</details>

**3.18 `resources/views/dasbor/mahasiswa.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Akun saya')

@section('content')
<x-kelola :judul="'Halo, '.Str::before($user->name, ' ')" keterangan="Profil dan pesanan yang sedang berjalan.">
    <section>
        <h2 class="judul-kecil">Pesanan berjalan</h2>
        <ul class="mt-6 divide-y divide-navy/30">
            @forelse ($aktif as $pesanan)
                @include('pesanan._baris')
            @empty
                <li>Tidak ada pesanan yang sedang berjalan. <a href="{{ route('makanan.index') }}" class="tautan">Lihat makanan</a></li>
            @endforelse
        </ul>
        <p class="mt-6"><a href="{{ route('pesanan.index') }}" class="tautan">Riwayat pesanan</a> ({{ $selesai }} selesai)</p>
    </section>

    <section class="mt-10 border-t border-navy/30 pt-8">
        <h2 class="judul-kecil">Profil</h2>
        <form method="post" action="{{ route('akun.simpan') }}" class="mt-6 grid max-w-3xl items-end gap-x-10 gap-y-7 sm:grid-cols-2">
            @csrf
            @method('PUT')
            <label class="block">Nama
                <input class="field" name="name" value="{{ old('name', $user->name) }}" maxlength="100" autocomplete="name" required>
                <x-galat nama="name" />
            </label>
            <p>Email<br><span class="mt-1 block py-2">{{ $user->email }}</span></p>
            <div><button class="btn">Simpan profil</button></div>
        </form>
    </section>
</x-kelola>
@endsection
````

</details>

**3.19 `resources/views/dasbor/penjual.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
<x-kelola judul="Dasbor" :keterangan="$toko->nama_toko">
    <dl class="grid gap-y-7 sm:grid-cols-3">
        <div><dt>Pesanan menunggu</dt><dd class="judul mt-2">{{ $menunggu }}</dd></div>
        <div><dt>Siap diambil</dt><dd class="judul mt-2">{{ $siap }}</dd></div>
        <div><dt>Penjualan hari ini</dt><dd class="judul mt-2">@rupiah($pendapatan)</dd></div>
    </dl>

    <section class="mt-10 border-t border-navy/30 pt-8">
        <h2 class="judul-kecil">Perlu dikerjakan</h2>
        <ul class="mt-6 divide-y divide-navy/30">
            @forelse ($terbaru as $pesanan)
                @include('pesanan._baris-masuk')
            @empty
                <li>Semua pesanan sudah selesai.</li>
            @endforelse
        </ul>
    </section>

    <section class="mt-10 border-t border-navy/30 pt-8">
        <h2 class="judul-kecil">Stok menipis</h2>
        <ul class="mt-6 space-y-2">
            @forelse ($menipis as $makanan)
                <li><a href="{{ route('makanan.edit', $makanan) }}" class="tautan">{{ $makanan->nama_makanan }}</a>: {{ $makanan->stok > 0 ? 'sisa '.$makanan->stok : 'habis' }}</li>
            @empty
                <li>Semua makanan masih punya lebih dari 3 porsi.</li>
            @endforelse
        </ul>
    </section>
</x-kelola>
@endsection
````

</details>

**3.20 `resources/views/pesanan/_aksi.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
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
````

</details>

**3.21 `resources/views/pesanan/_baris-masuk.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
<li class="grid items-center gap-x-8 gap-y-4 py-5 first:pt-0 last:pb-0 md:grid-cols-[1fr_auto_auto]">
    <div>
        <h3 class="text-xl font-bold"><a href="{{ route('pesanan-masuk.show', $pesanan) }}" class="hover:underline">{{ $pesanan->jumlah }} {{ $pesanan->makanan->nama_makanan }}</a></h3>
        <p>{{ $pesanan->user->name }}, {{ $pesanan->nomor }}, {{ $pesanan->created_at->translatedFormat('j M, H.i') }}</p>
    </div>
    <p class="flex items-center gap-5"><span class="harga">@rupiah($pesanan->total_harga)</span> <x-status :status="$pesanan->status" /></p>
    <div class="flex items-center gap-5 md:min-w-64 md:justify-end">@include('pesanan._aksi')</div>
</li>
````

</details>

**3.22 `resources/views/pesanan/_baris.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
{{-- Satu baris pesanan milik mahasiswa --}}
<li class="grid items-center gap-x-6 gap-y-3 py-5 first:pt-0 last:pb-0 sm:grid-cols-[1fr_auto_auto]">
    <div>
        <h3 class="text-xl font-bold"><a href="{{ route('pesanan.show', $pesanan) }}" class="hover:underline">{{ $pesanan->jumlah }} {{ $pesanan->makanan->nama_makanan }}</a></h3>
        <p>{{ $pesanan->makanan->toko->nama_toko }}, {{ $pesanan->nomor }}, {{ $pesanan->created_at->translatedFormat('j M Y, H.i') }}</p>
    </div>
    <p class="harga">@rupiah($pesanan->total_harga)</p>
    <p><x-status :status="$pesanan->status" /></p>
</li>
````

</details>

**3.23 `resources/views/pesanan/_rincian.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
<dl class="grid gap-x-10 gap-y-6 sm:grid-cols-2">
    <div><dt class="text-base">Makanan</dt><dd class="text-xl font-bold">{{ $pesanan->makanan->nama_makanan }}</dd></div>
    <div><dt class="text-base">Status</dt><dd class="mt-1"><x-status :status="$pesanan->status" /></dd></div>
    <div><dt class="text-base">Jumlah</dt><dd class="text-xl">{{ $pesanan->jumlah }} porsi, masing-masing @rupiah($pesanan->harga_satuan)</dd></div>
    <div><dt class="text-base">Total, bayar di kios</dt><dd class="harga mt-1 text-4xl">@rupiah($pesanan->total_harga)</dd></div>
    <div><dt class="text-base">Dipesan</dt><dd>{{ $pesanan->created_at->translatedFormat('l, j F Y, H.i') }}</dd></div>
    <div>
        @if ($pesanan->waktu_ambil)
            <dt class="text-base">Diambil</dt><dd>{{ $pesanan->waktu_ambil->translatedFormat('l, j F Y, H.i') }}</dd>
        @else
            <dt class="text-base">Batas pengambilan</dt><dd>{{ str_replace(':', '.', substr($pesanan->makanan->batas_jam_ambil, 0, 5)) }}</dd>
        @endif
    </div>
</dl>
<x-galat nama="status" />
````

</details>

**3.24 `resources/views/pesanan/form.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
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
````

</details>

**3.25 `resources/views/pesanan/index.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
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
````

</details>

**3.26 `resources/views/pesanan/masuk-show.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Pesanan '.$pesanan->nomor)

@section('content')
<x-kelola :judul="'Pesanan '.$pesanan->nomor" :keterangan="'Dari '.$pesanan->user->name">
    @include('pesanan._rincian')
    @if ($pesanan->status->aktif())
        <div class="mt-9 flex flex-wrap items-center gap-6 border-t border-navy/30 pt-7">@include('pesanan._aksi')</div>
    @endif
</x-kelola>
@endsection
````

</details>

**3.27 `resources/views/pesanan/masuk.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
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
    <x-galat nama="status" />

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
````

</details>

**3.28 `resources/views/pesanan/show.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Pesanan '.$pesanan->nomor)

@section('content')
<x-kelola :judul="'Pesanan '.$pesanan->nomor">
    <x-slot:aksi><a href="{{ route('pesanan.index') }}" class="tautan">Semua pesanan</a></x-slot:aksi>

    @if ($pesanan->status->value === 'siap_diambil')
        <p class="mb-8 bg-pink p-5 text-xl font-bold">Makananmu sudah siap. Tunjukkan nomor {{ $pesanan->nomor }} di kios.</p>
    @endif

    @include('pesanan._rincian')

    <div class="mt-8 border-t border-navy/30 pt-6">
        <h2 class="judul-kecil">Ambil di</h2>
        <p class="mt-3"><strong>{{ $pesanan->makanan->toko->nama_toko }}</strong><br>{{ $pesanan->makanan->toko->alamat }}<br>{{ $pesanan->makanan->toko->kontak }}</p>
    </div>

    @if ($pesanan->status->tujuan('mahasiswa'))
        <div class="mt-8">
            <x-konfirmasi id="batal" :action="route('pesanan.batal', $pesanan)" method="PATCH" tombol="Batalkan pesanan" ya="Ya, batalkan" judul="Batalkan pesanan ini?">
                <p>Stok akan dikembalikan dan pesanan tidak bisa diaktifkan lagi.</p>
            </x-konfirmasi>
        </div>
    @endif
</x-kelola>
@endsection
````

</details>

**3.29 `tests/Feature/PesananTest.php`** (Test, Test, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace Tests\Feature;

use App\Enums\StatusPesanan;
use App\Models\Kategori;
use App\Models\Makanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PesananTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    private User $penjual;

    private Makanan $makanan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo(now()->setTime(12, 0));

        $this->mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
        $this->penjual = $this->buatPenjual();
        $this->makanan = $this->penjual->toko->makanans()->create([
            'kategori_id' => Kategori::create(['nama_kategori' => 'Uji'])->id,
            'nama_makanan' => 'Bakso', 'harga_asli' => 15000, 'harga_diskon' => 9000, 'stok' => 5, 'batas_jam_ambil' => '20:00',
        ]);
    }

    private function buatPenjual(): User
    {
        $penjual = User::factory()->create(['role' => 'penjual']);
        $penjual->toko()->create(['nama_toko' => 'Warung', 'alamat' => 'Kios 1', 'kontak' => '08123456789', 'jam_buka' => '08.00-20.00']);

        return $penjual;
    }

    private function pesan(int|string $jumlah = 2, array $data = [])
    {
        return $this->actingAs($this->mahasiswa)
            ->post("/makanan/{$this->makanan->id}/pesan", $data + ['jumlah' => $jumlah, 'token' => (string) Str::uuid()]);
    }

    private function ubah(Pesanan $pesanan, string $status, ?User $oleh = null)
    {
        return $this->actingAs($oleh ?? $this->penjual)->patch("/pesanan-masuk/{$pesanan->id}", ['status' => $status]);
    }

    private function stok(): int
    {
        return $this->makanan->fresh()->stok;
    }

    public function test_pesan_mengurangi_stok_dan_menghitung_total_di_server(): void
    {
        $this->pesan(2, ['total_harga' => 1, 'harga_satuan' => 1])->assertSessionHasNoErrors();

        $pesanan = Pesanan::sole();
        $this->assertSame(3, $this->stok());
        $this->assertEquals(18000, $pesanan->total_harga);
        $this->assertSame(StatusPesanan::Menunggu, $pesanan->status);
        $this->get("/pesanan/{$pesanan->id}")->assertOk()->assertSee('Rp18.000');
    }

    public function test_jumlah_tidak_valid_atau_melebihi_stok_ditolak(): void
    {
        foreach ([0, -1, 6, 'abc', '1.5', 101] as $jumlah) {
            $this->pesan($jumlah)->assertSessionHasErrors('jumlah');
        }

        $this->assertSame(5, $this->stok());
        $this->assertSame(0, Pesanan::count());
    }

    public function test_form_yang_terkirim_dua_kali_hanya_membuat_satu_pesanan(): void
    {
        $token = (string) Str::uuid();
        $this->pesan(2, ['token' => $token]);
        $this->pesan(2, ['token' => $token]);

        $this->assertSame(1, Pesanan::count());
        $this->assertSame(3, $this->stok());
    }

    public function test_pesanan_ditolak_setelah_batas_jam(): void
    {
        $this->travelTo(now()->setTime(20, 1));

        $this->pesan(1)->assertSessionHasErrors('jumlah');
        $this->assertSame(5, $this->stok());
    }

    public function test_pembatalan_mengembalikan_stok_tepat_satu_kali(): void
    {
        $this->pesan(2);
        $pesanan = Pesanan::sole();

        $this->patch("/pesanan/{$pesanan->id}/batal")->assertSessionHasNoErrors();
        $this->patch("/pesanan/{$pesanan->id}/batal")->assertSessionHasErrors('status');
        $this->ubah($pesanan, 'dibatalkan')->assertSessionHasErrors('status');

        $this->assertSame(5, $this->stok());
    }

    public function test_alur_status_sampai_selesai(): void
    {
        $this->pesan(1);
        $pesanan = Pesanan::sole();

        $this->ubah($pesanan, 'selesai')->assertSessionHasErrors('status');
        $this->ubah($pesanan, 'siap_diambil')->assertSessionHasNoErrors();
        $this->ubah($pesanan, 'menunggu')->assertSessionHasErrors('status');

        // Mahasiswa tidak bisa membatalkan makanan yang sudah disiapkan.
        $this->actingAs($this->mahasiswa)->patch("/pesanan/{$pesanan->id}/batal")->assertSessionHasErrors('status');

        $this->ubah($pesanan, 'selesai')->assertSessionHasNoErrors();
        $this->ubah($pesanan, 'dibatalkan')->assertSessionHasErrors('status');

        $this->assertSame(StatusPesanan::Selesai, $pesanan->fresh()->status);
        $this->assertNotNull($pesanan->fresh()->waktu_ambil);
        $this->assertSame(4, $this->stok());
    }

    public function test_harga_pesanan_lama_tidak_ikut_berubah(): void
    {
        $this->pesan(1);
        $this->makanan->update(['harga_diskon' => 12000]);

        $this->assertEquals(9000, Pesanan::sole()->total_harga);
    }

    public function test_hak_akses(): void
    {
        $this->pesan(1);
        $pesanan = Pesanan::sole();

        $lain = User::factory()->create(['role' => 'mahasiswa']);
        $this->actingAs($lain)->get("/pesanan/{$pesanan->id}")->assertForbidden();
        $this->actingAs($lain)->patch("/pesanan/{$pesanan->id}/batal")->assertForbidden();

        $penjualLain = $this->buatPenjual();
        $this->ubah($pesanan, 'siap_diambil', $penjualLain)->assertForbidden();
        $this->actingAs($penjualLain)->get("/pesanan-masuk/{$pesanan->id}")->assertForbidden();
        $this->actingAs($penjualLain)->get('/pesanan-masuk')->assertOk()->assertDontSee($pesanan->nomor);

        $this->actingAs($this->penjual)->post("/makanan/{$this->makanan->id}/pesan", ['jumlah' => 1, 'token' => (string) Str::uuid()])->assertForbidden();
        $this->actingAs($this->mahasiswa)->get('/pesanan-masuk')->assertForbidden();
        $this->assertSame(StatusPesanan::Menunggu, $pesanan->fresh()->status);
    }

    public function test_tamu_diarahkan_masuk_lalu_kembali_ke_form(): void
    {
        $url = "/makanan/{$this->makanan->id}/pesan";
        $this->get($url)->assertRedirect('/login');
        $this->post('/login', ['email' => $this->mahasiswa->email, 'password' => 'password'])->assertRedirect($url);
        $this->get($url)->assertRedirect("/makanan/{$this->makanan->id}#pesan");
    }

    public function test_makanan_dan_toko_dengan_pesanan_aktif_tidak_bisa_dihapus(): void
    {
        $this->pesan(1);
        $pesanan = Pesanan::sole();

        $this->actingAs($this->penjual)->delete("/makanan-saya/{$this->makanan->id}")->assertSessionHas('error');
        $this->delete('/toko-saya')->assertSessionHas('error');
        $this->assertNotSoftDeleted($this->makanan);

        // Setelah selesai boleh dihapus, dan riwayat mahasiswa tetap terbaca.
        $this->ubah($pesanan, 'siap_diambil');
        $this->ubah($pesanan, 'selesai');
        $this->delete("/makanan-saya/{$this->makanan->id}");
        $this->delete('/toko-saya');
        $this->assertSoftDeleted($this->makanan);
        $this->actingAs($this->mahasiswa)->get('/pesanan')->assertOk()->assertSee('Bakso');
        $this->get("/pesanan/{$pesanan->id}")->assertOk();
    }

    public function test_dashboard(): void
    {
        $this->pesan(4);

        $this->get('/akun')->assertOk()->assertSee('Bakso');
        $this->put('/akun', ['name' => 'Nama Baru', 'role' => 'penjual']);
        $this->assertSame(['Nama Baru', 'mahasiswa'], [$this->mahasiswa->fresh()->name, $this->mahasiswa->fresh()->role]);
        $this->actingAs($this->penjual)->get('/dasbor')->assertOk()->assertSee('Rp36.000')->assertSee('sisa 1');
        $this->get('/pesanan-masuk?status=menunggu')->assertOk()->assertSee('Bakso');
        $this->get('/pesanan-masuk?status[]=x')->assertOk();
    }
}
````

</details>

### Kode Langkah 4: Kategori dan API

**4.1 `bootstrap/app.php`** (Konfigurasi, Backend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => \App\Http\Middleware\Role::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Bentuk error API dibuat sama dengan jawaban berhasil.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return $response;
            }

            $status = $response->getStatusCode();

            return response()->json(array_filter([
                'success' => false,
                'message' => match ($status) {
                    404 => 'Data tidak ditemukan.',
                    405 => 'Metode ini tidak didukung.',
                    422 => 'Data yang dikirim tidak valid.',
                    429 => 'Terlalu banyak permintaan. Coba lagi sebentar.',
                    default => 'Terjadi kesalahan di server.',
                },
                'errors' => $e instanceof ValidationException ? $e->errors() : null,
            ], fn ($nilai) => $nilai !== null), $status, $status === 422 ? [] : $response->headers->all());
        });
    })->create();
````

</details>

**4.2 `app/Http/Resources/MakananResource.php`** (Resource API, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MakananResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama_makanan,
            'deskripsi' => $this->deskripsi,
            'harga_asli' => (float) $this->harga_asli,
            'harga_diskon' => (float) $this->harga_diskon,
            'stok' => $this->stok,
            'tersedia' => $this->stok > 0,
            'batas_jam_ambil' => substr($this->batas_jam_ambil, 0, 5),
            'foto' => $this->foto_url,
            'kategori' => ['id' => $this->kategori->id, 'nama' => $this->kategori->nama_kategori],
            'toko' => ['id' => $this->toko->id, 'nama' => $this->toko->nama_toko, 'alamat' => $this->toko->alamat],
        ];
    }
}
````

</details>

**4.3 `app/Http/Controllers/Api/KatalogController.php`** (Controller, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MakananResource;
use App\Models\Kategori;
use App\Models\Makanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// API baca untuk katalog. Bentuk jawaban selalu: success, message, data, dan meta bila ada halaman.
class KatalogController extends Controller
{
    public function makanan(Request $request): JsonResponse
    {
        $filter = $request->validate([
            'q' => 'nullable|string|max:100',
            'kategori_id' => 'nullable|integer|exists:kategoris,id',
            'tersedia' => 'nullable|boolean',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        $halaman = Makanan::with(['toko', 'kategori'])
            ->whereHas('toko')
            ->when($filter['q'] ?? null, fn ($query, $q) => $query->where('nama_makanan', 'like', "%{$q}%"))
            ->when($filter['kategori_id'] ?? null, fn ($query, $id) => $query->where('kategori_id', $id))
            ->when($request->boolean('tersedia'), fn ($query) => $query->where('stok', '>', 0))
            ->orderBy('id')
            ->paginate((int) ($filter['per_page'] ?? 12));

        return $this->jawab(MakananResource::collection($halaman->items()), meta: [
            'halaman' => $halaman->currentPage(),
            'halaman_terakhir' => $halaman->lastPage(),
            'per_halaman' => $halaman->perPage(),
            'total' => $halaman->total(),
        ]);
    }

    public function detail(int $id): JsonResponse
    {
        return $this->jawab(new MakananResource(
            Makanan::with(['toko', 'kategori'])->whereHas('toko')->findOrFail($id)
        ));
    }

    public function stok(int $id): JsonResponse
    {
        $makanan = Makanan::whereHas('toko')->findOrFail($id);

        return $this->jawab([
            'id' => $makanan->id,
            'stok' => $makanan->stok,
            'bisa_dipesan' => $makanan->stok > 0 && ! $makanan->lewatBatasAmbil(),
        ]);
    }

    public function kategori(): JsonResponse
    {
        return $this->jawab(Kategori::orderBy('nama_kategori')->get()->map(fn ($kategori) => [
            'id' => $kategori->id,
            'nama' => $kategori->nama_kategori,
        ]));
    }

    private function jawab(mixed $data, ?array $meta = null): JsonResponse
    {
        return response()->json(array_filter([
            'success' => true,
            'message' => 'Berhasil',
            'data' => $data,
            'meta' => $meta,
        ], fn ($nilai) => $nilai !== null));
    }
}
````

</details>

**4.4 `app/Http/Controllers/KategoriController.php`** (Controller, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Makanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Kategori dipakai bersama oleh semua toko.
 * Karena itu penjual hanya boleh mengubah kategori yang tidak dipakai toko lain,
 * dan hanya boleh menghapus kategori yang tidak dipakai sama sekali.
 */
class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $toko_id = $request->user()->toko?->id;

        $kategoris = Kategori::withCount([
            'makanans as total' => fn ($query) => $query->withTrashed(),
            'makanans as milik_lain' => fn ($query) => $query->withTrashed()->where('toko_id', '!=', $toko_id ?? 0),
        ])->orderBy('nama_kategori')->get();

        return view('kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        Kategori::create($this->validasi($request));

        return redirect()->route('kategori.index')->with('ok', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        if ($this->dipakaiTokoLain($request, $kategori)) {
            return back()->with('error', 'Kategori ini juga dipakai toko lain, jadi namanya tidak bisa diubah.');
        }

        $kategori->update($this->validasi($request, $kategori));

        return redirect()->route('kategori.index')->with('ok', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Makanan yang sudah dihapus tetap dihitung karena masih tersimpan di database.
        if (Makanan::withTrashed()->where('kategori_id', $kategori->id)->exists()) {
            return back()->with('error', 'Kategori masih dipakai makanan, jadi tidak bisa dihapus.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')->with('ok', 'Kategori dihapus.');
    }

    private function validasi(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategoris')->ignore($kategori)],
        ]);
    }

    private function dipakaiTokoLain(Request $request, Kategori $kategori): bool
    {
        return Makanan::withTrashed()
            ->where('kategori_id', $kategori->id)
            ->where('toko_id', '!=', $request->user()->toko?->id ?? 0)
            ->exists();
    }
}
````

</details>

**4.5 `routes/api.php`** (Route, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

use App\Http\Controllers\Api\KatalogController;
use Illuminate\Support\Facades\Route;

// Semua alamat di sini diawali /api. Dokumentasi: docs/api-documentation.md
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/makanan', [KatalogController::class, 'makanan']);
    Route::get('/makanan/{id}', [KatalogController::class, 'detail'])->whereNumber('id');
    Route::get('/makanan/{id}/stok', [KatalogController::class, 'stok'])->whereNumber('id');
    Route::get('/kategori', [KatalogController::class, 'kategori']);
});
````

</details>

**4.6 `routes/web.php`** (Route, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -4,4 +4,5 @@
 use App\Http\Controllers\DasborController;
 use App\Http\Controllers\HomeController;
+use App\Http\Controllers\KategoriController;
 use App\Http\Controllers\PesananController;
 use App\Http\Controllers\PesananMasukController;
@@ -56,4 +57,7 @@
     Route::delete('/toko-saya', [TokoController::class, 'destroy']);
 
+    // Kelola kategori
+    Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'update', 'destroy']);
+
     // Kelola makanan
     Route::get('/makanan-saya', [MakananController::class, 'mine'])->name('makanan.saya');
````

</details>

**4.7 `resources/views/components/kelola.blade.php`** (Komponen, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -13,5 +13,5 @@
     @if (auth()->user()?->role === 'penjual' && auth()->user()->toko)
         <nav class="mt-8 flex gap-7 overflow-x-auto px-5 pb-1 sm:px-16" aria-label="Kelola">
-            @foreach (['dasbor' => 'Dasbor', 'pesanan-masuk.index' => 'Pesanan masuk', 'makanan.saya' => 'Makanan saya', 'toko.saya' => 'Toko saya'] as $rute => $label)
+            @foreach (['dasbor' => 'Dasbor', 'pesanan-masuk.index' => 'Pesanan masuk', 'makanan.saya' => 'Makanan saya', 'kategori.index' => 'Kategori', 'toko.saya' => 'Toko saya'] as $rute => $label)
                 <a href="{{ route($rute) }}" @class(['whitespace-nowrap underline-offset-4 hover:underline', 'underline decoration-2' => request()->routeIs($rute)])>{{ $label }}</a>
             @endforeach
````

</details>

**4.8 `resources/views/kategori/index.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<x-kelola judul="Kategori" keterangan="Kategori dipakai bersama oleh semua toko.">
    <form method="post" action="{{ route('kategori.store') }}" class="flex max-w-xl flex-wrap items-end gap-6">
        @csrf
        <label class="block grow">Kategori baru
            <input class="field" name="nama_kategori" value="{{ old('nama_kategori') }}" maxlength="100" required>
            <x-galat nama="nama_kategori" />
        </label>
        <button class="btn">Tambah</button>
    </form>

    <ul class="mt-10 divide-y divide-navy/30 border-t border-navy/30">
        @foreach ($kategoris as $kategori)
            <li class="flex flex-wrap items-center justify-between gap-x-6 gap-y-2 py-4">
                <p><strong class="text-xl">{{ $kategori->nama_kategori }}</strong><br>{{ $kategori->total ? 'Dipakai '.$kategori->total.' makanan' : 'Belum dipakai' }}</p>
                <div class="flex gap-6">
                    @if (! $kategori->milik_lain)
                        <x-konfirmasi :id="'ubah-'.$kategori->id" :action="route('kategori.update', $kategori)" method="PUT" tombol="Ubah" ya="Simpan" judul="Ubah nama kategori">
                            <x-slot:isian><label class="block w-full">Nama kategori<input class="field" name="nama_kategori" value="{{ $kategori->nama_kategori }}" maxlength="100" required></label></x-slot:isian>
                        </x-konfirmasi>
                    @endif
                    @if (! $kategori->total)
                        <x-konfirmasi :id="'hapus-'.$kategori->id" :action="route('kategori.destroy', $kategori)" :judul="'Hapus kategori '.$kategori->nama_kategori.'?'">
                            <p>Kategori ini belum dipakai makanan mana pun.</p>
                        </x-konfirmasi>
                    @endif
                    @if ($kategori->milik_lain)
                        <span class="text-base">Dipakai toko lain</span>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
</x-kelola>
@endsection
````

</details>

**4.9 `tests/Feature/KategoriDanApiTest.php`** (Test, Test, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Makanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriDanApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function penjual(int $nomor): User
    {
        return User::where('email', "penjual{$nomor}@kantinhemat.test")->first();
    }

    public function test_crud_kategori(): void
    {
        $this->actingAs($this->penjual(1))->get('/kategori')->assertOk()->assertSee('Makanan Berat');
        $this->post('/kategori', ['nama_kategori' => 'Salad'])->assertSessionHasNoErrors();
        $this->post('/kategori', ['nama_kategori' => 'Salad'])->assertSessionHasErrors('nama_kategori');

        $salad = Kategori::where('nama_kategori', 'Salad')->first();
        $this->put("/kategori/{$salad->id}", ['nama_kategori' => 'Salad Buah'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('kategoris', ['nama_kategori' => 'Salad Buah']);
        $this->delete("/kategori/{$salad->id}");
        $this->assertModelMissing($salad);
    }

    public function test_kategori_yang_dipakai_dilindungi(): void
    {
        $berat = Kategori::where('nama_kategori', 'Makanan Berat')->first();

        $this->actingAs($this->penjual(1))->put("/kategori/{$berat->id}", ['nama_kategori' => 'X'])->assertSessionHas('error');
        $this->delete("/kategori/{$berat->id}")->assertSessionHas('error');
        $this->assertSame('Makanan Berat', $berat->fresh()->nama_kategori);
    }

    public function test_mahasiswa_tidak_bisa_mengelola_kategori(): void
    {
        $this->actingAs(User::where('role', 'mahasiswa')->first())->post('/kategori', ['nama_kategori' => 'Y'])->assertForbidden();
    }

    public function test_api_katalog(): void
    {
        $this->getJson('/api/makanan?per_page=5')->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 16)
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure(['data' => [['id', 'nama', 'harga_asli', 'harga_diskon', 'stok', 'tersedia', 'foto', 'kategori' => ['id', 'nama'], 'toko' => ['id', 'nama']]]]);

        $this->getJson('/api/makanan?q=soto')->assertJsonCount(1, 'data')->assertJsonPath('data.0.nama', 'Soto Ayam');
        $this->getJson('/api/makanan?tersedia=1')->assertJsonPath('meta.total', 15);
        $this->getJson('/api/kategori')->assertOk()->assertJsonCount(5, 'data');
    }

    public function test_api_detail_dan_stok(): void
    {
        $makanan = Makanan::where('nama_makanan', 'Bakso Kuah')->first();

        $this->getJson("/api/makanan/{$makanan->id}")->assertOk()->assertJsonPath('data.harga_diskon', 12000);
        $this->getJson("/api/makanan/{$makanan->id}/stok")->assertOk()->assertJsonPath('data.stok', 7);
    }

    public function test_api_error_konsisten_dan_tidak_membocorkan_detail(): void
    {
        $this->get('/api/makanan/99999')->assertNotFound()->assertExactJson(['success' => false, 'message' => 'Data tidak ditemukan.']);
        $this->get('/api/tidak-ada')->assertNotFound()->assertJsonPath('success', false);
        $this->get('/api/makanan?per_page=500')->assertUnprocessable()->assertJsonPath('success', false)->assertJsonStructure(['errors' => ['per_page']]);
        $this->post('/api/makanan')->assertStatus(405)->assertJsonPath('success', false);
    }
}
````

</details>

### Kode Langkah 5: Dokumentasi

Langkah ini hanya berisi `README.md` dan folder `docs/`, tanpa kode program.

### Kode Langkah 6: Pembayaran tunai dan QRIS

**6.1 `package.json`** (Konfigurasi, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -13,4 +13,5 @@
         "concurrently": "^10.0.3",
         "laravel-vite-plugin": "^3.1",
+        "qrcode-generator": "^2.0.4",
         "tailwindcss": "^4.0.0",
         "vite": "^8.0.0"
````

</details>

**6.2 `database/migrations/2026_12_24_100000_add_pembayaran_to_pesanans_and_tokos.php`** (Migration, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            // Dipilih mahasiswa saat memesan, dipastikan penjual saat pembayaran diterima.
            $table->string('metode_bayar', 10)->default('tunai');
            // Hanya untuk tunai, dipakai menghitung kembalian.
            $table->decimal('uang_diterima', 14, 2)->nullable();
            $table->dateTime('dibayar_pada')->nullable();
        });

        Schema::table('tokos', function (Blueprint $table) {
            // Gambar QRIS resmi milik toko.
            $table->string('qris')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tokos', fn (Blueprint $table) => $table->dropColumn('qris'));
        Schema::table('pesanans', fn (Blueprint $table) => $table->dropColumn(['metode_bayar', 'uang_diterima', 'dibayar_pada']));
    }
};
````

</details>

**6.3 `app/Enums/MetodeBayar.php`** (Enum, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Enums;

enum MetodeBayar: string
{
    case Tunai = 'tunai';
    case Qris = 'qris';

    public function label(): string
    {
        return $this === self::Tunai ? 'Tunai' : 'QRIS';
    }
}
````

</details>

**6.4 `app/Models/Pesanan.php`** (Model, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -3,4 +3,5 @@
 namespace App\Models;
 
+use App\Enums\MetodeBayar;
 use App\Enums\StatusPesanan;
 use Illuminate\Database\Eloquent\Builder;
@@ -20,4 +21,7 @@ class Pesanan extends Model
         'status',
         'waktu_ambil',
+        'metode_bayar',
+        'uang_diterima',
+        'dibayar_pada',
     ];
 
@@ -28,4 +32,7 @@ class Pesanan extends Model
         'status' => StatusPesanan::class,
         'waktu_ambil' => 'datetime',
+        'metode_bayar' => MetodeBayar::class,
+        'uang_diterima' => 'decimal:2',
+        'dibayar_pada' => 'datetime',
     ];
 
@@ -51,4 +58,9 @@ public function scopeUntukToko(Builder $query, Toko $toko): void
     }
 
+    public function getKembalianAttribute(): float
+    {
+        return max(0, (float) $this->uang_diterima - (float) $this->total_harga);
+    }
+
     public function getNomorAttribute(): string
     {
````

</details>

**6.5 `app/Models/Toko.php`** (Model, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -16,4 +16,5 @@ class Toko extends Model
         'jam_buka',
         'foto',
+        'qris',
     ];
````

</details>

**6.6 `app/Services/LayananPesanan.php`** (Service, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -3,4 +3,5 @@
 namespace App\Services;
 
+use App\Enums\MetodeBayar;
 use App\Enums\StatusPesanan;
 use App\Models\Makanan;
@@ -15,7 +16,7 @@
 class LayananPesanan
 {
-    public function buat(User $pembeli, int $makananId, int $jumlah, string $token): Pesanan
+    public function buat(User $pembeli, int $makananId, int $jumlah, string $token, MetodeBayar $metode = MetodeBayar::Tunai): Pesanan
     {
-        return DB::transaction(function () use ($pembeli, $makananId, $jumlah, $token) {
+        return DB::transaction(function () use ($pembeli, $makananId, $jumlah, $token, $metode) {
             // Baris makanan dikunci, jadi dua pembeli tidak memakai stok yang sama.
             // Diawali perintah tulis supaya SQLite ikut mengantre, bukan gagal karena terkunci.
@@ -51,11 +52,12 @@ public function buat(User $pembeli, int $makananId, int $jumlah, string $token):
                 'total_harga' => $makanan->harga_diskon * $jumlah,
                 'status' => StatusPesanan::Menunggu,
+                'metode_bayar' => $metode,
             ]);
         }, 3);
     }
 
-    public function ubahStatus(Pesanan $pesanan, StatusPesanan $tujuan, string $peran): Pesanan
+    public function ubahStatus(Pesanan $pesanan, StatusPesanan $tujuan, string $peran, ?MetodeBayar $metode = null, ?float $uang = null): Pesanan
     {
-        return DB::transaction(function () use ($pesanan, $tujuan, $peran) {
+        return DB::transaction(function () use ($pesanan, $tujuan, $peran, $metode, $uang) {
             Pesanan::whereKey($pesanan->id)->touch();
             $pesanan = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
@@ -68,9 +70,11 @@ public function ubahStatus(Pesanan $pesanan, StatusPesanan $tujuan, string $pera
             }
 
+            $bayar = $tujuan === StatusPesanan::Selesai ? $this->pembayaran($pesanan, $metode, $uang) : [];
+
             // Hanya berhasil bila status belum diubah permintaan lain, jadi stok kembali tepat satu kali.
             $berubah = Pesanan::whereKey($pesanan->id)->where('status', $asal)->update([
                 'status' => $tujuan,
                 'waktu_ambil' => $tujuan === StatusPesanan::Selesai ? now() : null,
-            ]);
+            ] + $bayar);
 
             if ($berubah === 1 && $tujuan === StatusPesanan::Dibatalkan) {
@@ -81,3 +85,21 @@ public function ubahStatus(Pesanan $pesanan, StatusPesanan $tujuan, string $pera
         }, 3);
     }
+
+    // Pesanan hanya bisa selesai bila pembayarannya dicatat, termasuk yang tunai.
+    private function pembayaran(Pesanan $pesanan, ?MetodeBayar $metode, ?float $uang): array
+    {
+        if (! $metode) {
+            throw ValidationException::withMessages(['metode_bayar' => 'Pilih metode pembayaran dulu.']);
+        }
+
+        if ($metode === MetodeBayar::Tunai && ($uang === null || $uang < (float) $pesanan->total_harga)) {
+            throw ValidationException::withMessages(['uang_diterima' => 'Uang yang diterima kurang dari total pesanan.']);
+        }
+
+        return [
+            'metode_bayar' => $metode,
+            'uang_diterima' => $metode === MetodeBayar::Tunai ? $uang : null,
+            'dibayar_pada' => now(),
+        ];
+    }
 }
````

</details>

**6.7 `app/Http/Controllers/DasborController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -43,5 +43,10 @@ public function penjual(Request $request)
             'menunggu' => $pesanan()->where('status', StatusPesanan::Menunggu)->count(),
             'siap' => $pesanan()->where('status', StatusPesanan::SiapDiambil)->count(),
-            'pendapatan' => $pesanan()->where('status', StatusPesanan::Selesai)->whereDate('waktu_ambil', today())->sum('total_harga'),
+            'penjualan' => $pesanan()->where('status', StatusPesanan::Selesai)
+                ->whereDate('dibayar_pada', today())
+                ->toBase()
+                ->selectRaw('metode_bayar, sum(total_harga) as total')
+                ->groupBy('metode_bayar')
+                ->pluck('total', 'metode_bayar'),
             'terbaru' => $pesanan()->aktif()->with(['makanan', 'user'])->oldest('id')->take(5)->get(),
             'menipis' => $toko->makanans()->where('stok', '<=', 3)->orderBy('stok')->get(),
````

</details>

**6.8 `app/Http/Controllers/PesananController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -3,4 +3,5 @@
 namespace App\Http\Controllers;
 
+use App\Enums\MetodeBayar;
 use App\Enums\StatusPesanan;
 use App\Models\Makanan;
@@ -8,4 +9,5 @@
 use App\Services\LayananPesanan;
 use Illuminate\Http\Request;
+use Illuminate\Validation\Rule;
 
 // Pesanan dari sisi mahasiswa
@@ -43,7 +45,8 @@ public function store(Request $request, Makanan $makanan, LayananPesanan $layana
             'jumlah' => 'required|integer|min:1|max:100',
             'token' => 'required|uuid',
+            'metode_bayar' => ['required', Rule::enum(MetodeBayar::class)],
         ]);
 
-        $pesanan = $layanan->buat($request->user(), $makanan->id, (int) $data['jumlah'], $data['token']);
+        $pesanan = $layanan->buat($request->user(), $makanan->id, (int) $data['jumlah'], $data['token'], MetodeBayar::from($data['metode_bayar']));
 
         return redirect()->route('pesanan.show', $pesanan)->with('ok', 'Pesanan terkirim ke penjual.');
````

</details>

**6.9 `app/Http/Controllers/PesananMasukController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -3,4 +3,5 @@
 namespace App\Http\Controllers;
 
+use App\Enums\MetodeBayar;
 use App\Enums\StatusPesanan;
 use App\Models\Pesanan;
@@ -41,5 +42,5 @@ public function show(Request $request, Pesanan $pesanan)
     {
         $this->cekPemilik($request, $pesanan);
-        $pesanan->load(['makanan', 'user']);
+        $pesanan->load(['makanan.toko', 'user']);
 
         return view('pesanan.masuk-show', compact('pesanan'));
@@ -50,6 +51,16 @@ public function update(Request $request, Pesanan $pesanan, LayananPesanan $layan
         $this->cekPemilik($request, $pesanan);
 
-        $data = $request->validate(['status' => ['required', Rule::enum(StatusPesanan::class)]]);
-        $pesanan = $layanan->ubahStatus($pesanan, StatusPesanan::from($data['status']), 'penjual');
+        $data = $request->validate([
+            'status' => ['required', Rule::enum(StatusPesanan::class)],
+            'metode_bayar' => ['required_if:status,selesai', Rule::enum(MetodeBayar::class)],
+            'uang_diterima' => 'nullable|required_if:metode_bayar,tunai|numeric|min:0|max:999999999',
+        ]);
+        $pesanan = $layanan->ubahStatus(
+            $pesanan,
+            StatusPesanan::from($data['status']),
+            'penjual',
+            MetodeBayar::tryFrom($data['metode_bayar'] ?? ''),
+            isset($data['uang_diterima']) ? (float) $data['uang_diterima'] : null,
+        );
 
         return back()->with('ok', "Pesanan {$pesanan->nomor}: {$pesanan->status->label()}.");
````

</details>

**6.10 `app/Http/Controllers/TokoController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -47,9 +47,11 @@ public function save(Request $request)
             'jam_buka' => 'required|string|max:50',
             'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
+            'qris' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
         ]);
-        unset($data['foto']);
+        unset($data['foto'], $data['qris']);
 
         $toko = $request->user()->toko()->withTrashed()->firstOrNew();
         $fotoLama = $toko->foto;
+        $qrisLama = $toko->qris;
 
         if ($request->hasFile('foto')) {
@@ -57,4 +59,8 @@ public function save(Request $request)
         }
 
+        if ($request->hasFile('qris')) {
+            $data['qris'] = $request->file('qris')->store('qris', 'public');
+        }
+
         $toko->fill($data);
         $toko->deleted_at = null;
@@ -66,4 +72,8 @@ public function save(Request $request)
         }
 
+        if (isset($data['qris']) && $qrisLama) {
+            Storage::disk('public')->delete($qrisLama);
+        }
+
         return redirect()->route('toko.saya')->with('ok', 'Profil toko disimpan.');
     }
````

</details>

**6.11 `lang/id/validation.php`** (Bahasa, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -24,4 +24,6 @@
     'regex' => 'Format :attribute tidak sesuai.',
     'required' => ':Attribute wajib diisi.',
+    'enum' => ':Attribute yang dipilih tidak tersedia.',
+    'required_if' => ':Attribute wajib diisi.',
     'string' => ':Attribute harus berupa teks.',
     'unique' => ':Attribute sudah dipakai.',
@@ -50,4 +52,7 @@
         'token' => 'token pesanan',
         'status' => 'status',
+        'metode_bayar' => 'metode pembayaran',
+        'uang_diterima' => 'uang yang diterima',
+        'qris' => 'gambar QRIS',
     ],
 ];
````

</details>

**6.12 `resources/js/app.js`** (JavaScript, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -1,2 +1,4 @@
+import qrcode from 'qrcode-generator';
+
 // Buka dan tutup dialog: data-buka="id" dan data-tutup
 document.addEventListener('click', (e) => {
@@ -47,2 +49,24 @@ document.querySelectorAll('[data-pesan]').forEach((form) => {
     hitung();
 });
+
+// QR contoh digambar di browser, tanpa layanan luar.
+document.querySelectorAll('[data-qr]').forEach((el) => {
+    const qr = qrcode(0, 'M');
+    qr.addData(el.dataset.qr);
+    qr.make();
+    el.innerHTML = qr.createSvgTag({ scalable: true, margin: 8 });
+});
+
+// Form pembayaran: isian uang hanya untuk tunai, kembalian dihitung langsung.
+document.querySelectorAll('[data-bayar]').forEach((form) => {
+    const uang = form.querySelector('[name="uang_diterima"]');
+    const segarkan = () => {
+        const metode = form.querySelector('[name="metode_bayar"]:checked')?.value;
+        form.querySelectorAll('[data-untuk]').forEach((el) => { el.hidden = el.dataset.untuk !== metode; });
+        uang.disabled = metode !== 'tunai';
+        const kembali = Math.max(0, (Number(uang.value) || 0) - Number(form.dataset.tagihan));
+        form.querySelector('[data-kembalian]').textContent = 'Rp' + kembali.toLocaleString('id-ID');
+    };
+    form.addEventListener('input', segarkan);
+    segarkan();
+});
````

</details>

**6.13 `resources/views/components/qris.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
{{-- QRIS toko. Tanpa gambar resmi, yang tampil adalah QR contoh yang tidak bisa dibayar. --}}
@props(['pesanan'])
@php($toko = $pesanan->makanan->toko)

<div {{ $attributes->class('w-full max-w-xs border border-navy bg-white p-5 text-center') }}>
    <p class="text-xl font-bold">{{ $toko->nama_toko }}</p>
    @if ($toko->qris)
        <img src="{{ asset('storage/'.$toko->qris) }}" alt="QRIS {{ $toko->nama_toko }}" class="mx-auto mt-3 w-full">
    @elseif (! app()->isProduction())
        <div class="mx-auto mt-3 aspect-square w-full" data-qr="CONTOH KANTINHEMAT, BUKAN QRIS. {{ $pesanan->nomor }}, Rp{{ (int) $pesanan->total_harga }}" role="img" aria-label="QR contoh"></div>
        <p class="mt-3 bg-rose p-2 text-base font-bold">QR contoh, bukan QRIS asli. Tidak bisa dipakai membayar.</p>
    @else
        <p class="mt-3">Toko belum memasang QRIS. Minta kodenya di kios.</p>
    @endif
    <p class="harga mt-4 text-3xl">@rupiah($pesanan->total_harga)</p>
    <p class="text-base">{{ $pesanan->nomor }}</p>
</div>
````

</details>

**6.14 `resources/views/dasbor/penjual.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -8,9 +8,10 @@
         <div><dt>Pesanan menunggu</dt><dd class="judul mt-2">{{ $menunggu }}</dd></div>
         <div><dt>Siap diambil</dt><dd class="judul mt-2">{{ $siap }}</dd></div>
-        <div><dt>Penjualan hari ini</dt><dd class="judul mt-2">@rupiah($pendapatan)</dd></div>
+        <div><dt>Penjualan hari ini</dt><dd class="judul mt-2">@rupiah($penjualan->sum())</dd><dd class="mt-2">Tunai @rupiah($penjualan['tunai'] ?? 0), QRIS @rupiah($penjualan['qris'] ?? 0)</dd></div>
     </dl>
 
     <section class="mt-10 border-t border-navy/30 pt-8">
         <h2 class="judul-kecil">Perlu dikerjakan</h2>
+        <x-galat nama="uang_diterima" /><x-galat nama="metode_bayar" />
         <ul class="mt-6 divide-y divide-navy/30">
             @forelse ($terbaru as $pesanan)
````

</details>

**6.15 `resources/views/home.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -92,5 +92,5 @@ class="absolute -right-24 bottom-6 w-48 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)
             ['Tentukan jumlah', 'Total harga dihitung otomatis. Periksa lagi sebelum mengirim pesanan.'],
             ['Tunggu disiapkan', 'Penjual mengubah status menjadi siap diambil saat makananmu sudah ada.'],
-            ['Ambil di kios', 'Datang sebelum batas jam, bayar di kios, dan pesanan selesai.'],
+            ['Ambil di kios', 'Datang sebelum batas jam, lalu bayar di kios dengan tunai atau QRIS.'],
         ] as $i => [$judul, $isi])
             <li>
````

</details>

**6.16 `resources/views/pesanan/_aksi.blade.php`** (Halaman, Frontend, ganti seluruh isi file)

<details><summary>Lihat kode</summary>

````blade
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
````

</details>

**6.17 `resources/views/pesanan/_rincian.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -3,5 +3,10 @@
     <div><dt class="text-base">Status</dt><dd class="mt-1"><x-status :status="$pesanan->status" /></dd></div>
     <div><dt class="text-base">Jumlah</dt><dd class="text-xl">{{ $pesanan->jumlah }} porsi, masing-masing @rupiah($pesanan->harga_satuan)</dd></div>
-    <div><dt class="text-base">Total, bayar di kios</dt><dd class="harga mt-1 text-4xl">@rupiah($pesanan->total_harga)</dd></div>
+    <div><dt class="text-base">{{ $pesanan->dibayar_pada ? 'Total, sudah dibayar' : 'Total, bayar di kios' }}</dt><dd class="harga mt-1 text-4xl">@rupiah($pesanan->total_harga)</dd></div>
+    <div>
+        <dt class="text-base">Pembayaran</dt>
+        <dd class="text-xl">{{ $pesanan->metode_bayar->label() }}@if ($pesanan->dibayar_pada), diterima {{ $pesanan->dibayar_pada->format('H.i') }}@endif</dd>
+        @if ($pesanan->uang_diterima)<dd>Uang @rupiah($pesanan->uang_diterima), kembali @rupiah($pesanan->kembalian)</dd>@endif
+    </div>
     <div><dt class="text-base">Dipesan</dt><dd>{{ $pesanan->created_at->translatedFormat('l, j F Y, H.i') }}</dd></div>
     <div>
@@ -13,3 +18,3 @@
     </div>
 </dl>
-<x-galat nama="status" />
+<x-galat nama="status" /><x-galat nama="uang_diterima" /><x-galat nama="metode_bayar" />
````

</details>

**6.18 `resources/views/pesanan/form.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -24,4 +24,14 @@ class="h-12 w-20 border-y border-navy bg-white text-center text-xl [appearance:t
             <x-galat nama="token" />
 
+            <fieldset class="mt-7">
+                <legend>Bayar di kios dengan</legend>
+                <div class="mt-2 flex gap-8">
+                    @foreach (App\Enums\MetodeBayar::cases() as $metode)
+                        <label class="flex items-center gap-3"><input type="radio" name="metode_bayar" value="{{ $metode->value }}" class="size-5 accent-navy" @checked(old('metode_bayar', 'tunai') === $metode->value)> {{ $metode->label() }}</label>
+                    @endforeach
+                </div>
+                <x-galat nama="metode_bayar" />
+            </fieldset>
+
             <p class="mt-7 flex items-baseline justify-between border-t border-navy pt-5">Total
                 <span class="harga text-4xl" data-total>@rupiah($makanan->harga_diskon)</span>
````

</details>

**6.19 `resources/views/pesanan/masuk-show.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -6,4 +6,7 @@
 <x-kelola :judul="'Pesanan '.$pesanan->nomor" :keterangan="'Dari '.$pesanan->user->name">
     @include('pesanan._rincian')
+    @if ($pesanan->status->value === 'siap_diambil')
+        <div class="mt-8"><h2 class="judul-kecil">QRIS untuk pembeli</h2><x-qris :pesanan="$pesanan" class="mt-4" /></div>
+    @endif
     @if ($pesanan->status->aktif())
         <div class="mt-9 flex flex-wrap items-center gap-6 border-t border-navy/30 pt-7">@include('pesanan._aksi')</div>
````

</details>

**6.20 `resources/views/pesanan/masuk.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -11,5 +11,5 @@
         @endforeach
     </nav>
-    <x-galat nama="status" />
+    <x-galat nama="status" /><x-galat nama="uang_diterima" /><x-galat nama="metode_bayar" />
 
     <ul class="divide-y divide-navy/30">
````

</details>

**6.21 `resources/views/pesanan/show.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -13,4 +13,12 @@
     @include('pesanan._rincian')
 
+    @if ($pesanan->status->value === 'siap_diambil' && $pesanan->metode_bayar->value === 'qris')
+        <div class="mt-8 border-t border-navy/30 pt-6">
+            <h2 class="judul-kecil">Bayar dengan QRIS</h2>
+            <p class="mt-3">Pindai di kios dan tunjukkan bukti bayarnya. Penjual yang menandai pesanan selesai.</p>
+            <x-qris :pesanan="$pesanan" class="mt-5" />
+        </div>
+    @endif
+
     <div class="mt-8 border-t border-navy/30 pt-6">
         <h2 class="judul-kecil">Ambil di</h2>
````

</details>

**6.22 `resources/views/toko/form.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -28,4 +28,14 @@
         </div>
 
+        <div class="flex flex-wrap items-end gap-6 sm:col-span-2">
+            @if ($toko?->qris)
+                <img src="{{ asset('storage/'.$toko->qris) }}" alt="QRIS saat ini" class="w-40">
+            @endif
+            <label class="block grow">{{ $toko?->qris ? 'Ganti QRIS' : 'QRIS toko' }} (gambar dari bank atau aplikasi pembayaranmu, maksimal 2 MB)
+                <input class="field" type="file" name="qris" accept=".jpg,.jpeg,.png,.webp">
+                <x-galat nama="qris" />
+            </label>
+        </div>
+
         <div class="sm:col-span-2"><button class="btn">{{ $toko ? 'Simpan perubahan' : 'Daftarkan toko' }}</button></div>
     </form>
````

</details>

**6.23 `tests/Feature/PembayaranTest.php`** (Test, Test, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace Tests\Feature;

use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Models\Makanan;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\LayananPesanan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PembayaranTest extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;

    private User $penjual;

    private Pesanan $pesanan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo(now()->setTime(12, 0));
        $this->seed();

        $this->mahasiswa = User::where('email', 'mahasiswa@kantinhemat.test')->first();
        $this->penjual = User::where('email', 'penjual2@kantinhemat.test')->first();
        $soto = Makanan::where('nama_makanan', 'Soto Ayam')->first(); // Rp11.000
        $layanan = app(LayananPesanan::class);
        $this->pesanan = $layanan->buat($this->mahasiswa, $soto->id, 2, (string) Str::uuid(), MetodeBayar::Qris);
        $layanan->ubahStatus($this->pesanan, StatusPesanan::SiapDiambil, 'penjual');
    }

    private function selesaikan(array $data)
    {
        return $this->actingAs($this->penjual)->patch("/pesanan-masuk/{$this->pesanan->id}", ['status' => 'selesai'] + $data);
    }

    public function test_pesanan_tidak_bisa_selesai_tanpa_pembayaran(): void
    {
        $this->selesaikan([])->assertSessionHasErrors('metode_bayar');
        $this->selesaikan(['metode_bayar' => 'transfer'])->assertSessionHasErrors('metode_bayar');
        $this->selesaikan(['metode_bayar' => 'tunai'])->assertSessionHasErrors('uang_diterima');
        $this->selesaikan(['metode_bayar' => 'tunai', 'uang_diterima' => 21999])->assertSessionHasErrors('uang_diterima');

        $this->assertSame(StatusPesanan::SiapDiambil, $this->pesanan->fresh()->status);
    }

    public function test_tunai_dicatat_dengan_kembalian_dan_boleh_berbeda_dari_pilihan_awal(): void
    {
        $this->selesaikan(['metode_bayar' => 'tunai', 'uang_diterima' => 50000])->assertSessionHasNoErrors();

        $pesanan = $this->pesanan->fresh();
        $this->assertSame([MetodeBayar::Tunai, 28000.0], [$pesanan->metode_bayar, $pesanan->kembalian]);
        $this->assertNotNull($pesanan->dibayar_pada);
        $this->actingAs($this->mahasiswa)->get("/pesanan/{$pesanan->id}")->assertSee('kembali Rp28.000');
    }

    public function test_qris_dicatat_dan_masuk_penjualan_hari_ini(): void
    {
        $this->selesaikan(['metode_bayar' => 'qris'])->assertSessionHasNoErrors();

        $this->assertNull($this->pesanan->fresh()->uang_diterima);
        $this->get('/dasbor')->assertSee('Tunai Rp0, QRIS Rp22.000');
    }

    public function test_qr_contoh_diganti_qris_toko_setelah_diunggah(): void
    {
        Storage::fake('public');
        $this->actingAs($this->mahasiswa)->get("/pesanan/{$this->pesanan->id}")->assertSee('bukan QRIS asli');

        $toko = $this->penjual->toko;
        $this->actingAs($this->penjual)->post('/toko-saya', $toko->only('nama_toko', 'alamat', 'kontak', 'jam_buka') + ['qris' => UploadedFile::fake()->image('q.png')])->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($toko->fresh()->qris);

        $this->actingAs($this->mahasiswa)->get("/pesanan/{$this->pesanan->id}")->assertDontSee('bukan QRIS asli')->assertSee($toko->fresh()->qris);
    }

    public function test_pesanan_yang_dibatalkan_tetap_ada_di_riwayat(): void
    {
        $this->actingAs($this->penjual)->patch("/pesanan-masuk/{$this->pesanan->id}", ['status' => 'dibatalkan'])->assertSessionHasNoErrors();

        $this->get('/pesanan-masuk?status=dibatalkan')->assertSee($this->pesanan->nomor);
        $this->actingAs($this->mahasiswa)->get('/pesanan')->assertSee($this->pesanan->nomor)->assertSee('Dibatalkan');
    }
}
````

</details>

**6.24 `tests/Feature/PesananTest.php`** (Test, Test, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -47,10 +47,10 @@ private function pesan(int|string $jumlah = 2, array $data = [])
     {
         return $this->actingAs($this->mahasiswa)
-            ->post("/makanan/{$this->makanan->id}/pesan", $data + ['jumlah' => $jumlah, 'token' => (string) Str::uuid()]);
+            ->post("/makanan/{$this->makanan->id}/pesan", $data + ['jumlah' => $jumlah, 'token' => (string) Str::uuid(), 'metode_bayar' => 'tunai']);
     }
 
-    private function ubah(Pesanan $pesanan, string $status, ?User $oleh = null)
+    private function ubah(Pesanan $pesanan, string $status, ?User $oleh = null, array $bayar = [])
     {
-        return $this->actingAs($oleh ?? $this->penjual)->patch("/pesanan-masuk/{$pesanan->id}", ['status' => $status]);
+        return $this->actingAs($oleh ?? $this->penjual)->patch("/pesanan-masuk/{$pesanan->id}", $bayar + ['status' => $status, 'metode_bayar' => 'tunai', 'uang_diterima' => 100000]);
     }
````

</details>

### Kode Langkah 7: Mitra toko

**7.1 `app/Http/Controllers/AuthController.php`** (Controller, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -36,4 +36,7 @@ private function home(string $message) {
             return redirect()->route($user->toko ? 'dasbor' : 'toko.saya')->with('ok', $message);
         }
+        if ($user->role === 'admin') {
+            return redirect()->route('mitra.index')->with('ok', $message);
+        }
         // Mahasiswa kembali ke halaman yang tadi ingin dibuka, misalnya form pesanan.
         return redirect()->intended(route('makanan.index'))->with('ok', $message);
````

</details>

**7.2 `app/Http/Controllers/MitraController.php`** (Controller, Backend, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * CRUD mitra toko untuk admin (tim KantinHemat).
 * Setiap toko punya satu akun penjual, jadi keduanya dibuat bersamaan.
 */
class MitraController extends Controller
{
    public function index()
    {
        $tokos = Toko::withTrashed()->with('user')->withCount('makanans')
            ->orderByRaw('deleted_at is not null')
            ->orderBy('nama_toko')
            ->paginate(20);

        return view('mitra.index', compact('tokos'));
    }

    public function create()
    {
        return view('mitra.form', ['toko' => new Toko]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request) + $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'password' => ['required', Password::min(8)],
        ]);
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('toko', 'public');
        }

        DB::transaction(function () use ($data) {
            $penjual = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'penjual',
            ]);
            $penjual->toko()->create($data);
        });

        return redirect()->route('mitra.index')->with('ok', 'Mitra toko ditambahkan.');
    }

    public function edit(Toko $toko)
    {
        return view('mitra.form', compact('toko'));
    }

    public function update(Request $request, Toko $toko)
    {
        $data = $this->validasi($request);
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('toko', 'public');
        }

        $toko->update($data);

        return redirect()->route('mitra.index')->with('ok', 'Data toko disimpan.');
    }

    public function destroy(Toko $toko)
    {
        if (Pesanan::untukToko($toko)->aktif()->exists()) {
            return back()->with('error', 'Toko masih punya pesanan yang belum selesai.');
        }

        $toko->delete();

        return back()->with('ok', 'Toko dinonaktifkan.');
    }

    public function pulihkan(int $id)
    {
        Toko::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('ok', 'Toko aktif lagi.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_toko' => ['required', 'string', 'max:100', Rule::unique('tokos')->ignore($request->route('toko'))],
            'alamat' => 'required|string|max:255',
            'kontak' => ['required', 'regex:/^[0-9+ -]{8,20}$/'],
            'jam_buka' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
````

</details>

**7.3 `routes/web.php`** (Route, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -5,4 +5,5 @@
 use App\Http\Controllers\HomeController;
 use App\Http\Controllers\KategoriController;
+use App\Http\Controllers\MitraController;
 use App\Http\Controllers\PesananController;
 use App\Http\Controllers\PesananMasukController;
@@ -42,4 +43,10 @@
 });
 
+// Fitur khusus admin: kelola mitra toko
+Route::middleware(['auth', 'role:admin'])->group(function () {
+    Route::resource('mitra', MitraController::class)->except('show')->parameters(['mitra' => 'toko']);
+    Route::patch('/mitra/{id}/pulihkan', [MitraController::class, 'pulihkan'])->whereNumber('id')->name('mitra.pulihkan');
+});
+
 // Fitur khusus penjual
 Route::middleware(['auth', 'role:penjual'])->group(function () {
````

</details>

**7.4 `database/seeders/DemoSeeder.php`** (Seeder, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -21,4 +21,10 @@ public function run(): void
         );
 
+        // Akun tim untuk menambah mitra toko. Peran admin tidak bisa dipilih di halaman daftar.
+        User::firstOrCreate(
+            ['email' => 'admin@kantinhemat.test'],
+            ['name' => 'Admin KantinHemat', 'password' => 'password123', 'role' => 'admin'],
+        );
+
         $kategori = Kategori::pluck('id', 'nama_kategori');
 
@@ -57,8 +63,6 @@ private function tokos(): array
                     ['Nasi Ayam Bakar', 'nasi-ayam-bakar', 'Makanan Berat', 22000, 14000, 8, '21:30', 'Nasi putih, ayam bakar bumbu kecap, sambal, selada, dan timun.'],
                     ['Nasi Ayam Kremes', 'nasi-ayam-kremes', 'Makanan Berat', 21000, 13000, 6, '21:30', 'Ayam goreng dengan kremes, tahu goreng, lalapan, dan sambal.'],
+                    ['Nasi Ayam Telur Asin', 'nasi-ayam-telur-asin', 'Makanan Berat', 23000, 15000, 4, '21:00', 'Ayam goreng saus telur asin, nasi, dan tumis sayur.'],
                     ['Nasi Ayam Serundeng', 'nasi-ayam-serundeng', 'Makanan Berat', 20000, 12000, 5, '21:00', 'Ayam goreng bertabur serundeng, sambal, dan timun.'],
-                    ['Nasi Bakar', 'nasi-bakar', 'Makanan Berat', 16000, 9000, 10, '21:00', 'Nasi berbumbu dibungkus daun pisang lalu dibakar.'],
-                    ['Tempe Orek Cabai', 'tempe-orek', 'Makanan Berat', 10000, 6000, 12, '20:30', 'Tempe tumis manis pedas dengan cabai hijau dan merah.'],
-                    ['Telur Balado', 'telur-balado', 'Makanan Berat', 9000, 5000, 14, '20:30', 'Telur rebus dengan bumbu balado merah.'],
                 ],
             ],
@@ -68,7 +72,6 @@ private function tokos(): array
                     ['Soto Ayam', 'soto-ayam', 'Makanan Berat', 17000, 11000, 9, '21:30', 'Kuah kuning, suwiran ayam, tauge, telur, dan jeruk nipis.'],
                     ['Bakso Kuah', 'bakso', 'Makanan Berat', 18000, 12000, 7, '21:30', 'Bakso sapi dengan kuah kaldu dan pangsit goreng.'],
-                    ['Mie Ayam', 'mie-ayam', 'Makanan Berat', 15000, 10000, 11, '21:00', 'Mie dengan potongan ayam kecap dan daun bawang.'],
                     ['Dimsum Siomay', 'dimsum', 'Makanan Ringan', 16000, 10000, 8, '20:30', 'Siomay kukus dengan taburan wortel.'],
-                    ['Rice Bowl Sambal Matah', 'rice-bowl', 'Makanan Berat', 20000, 13000, 0, '21:00', 'Nasi, telur, dan sambal matah dengan bawang merah segar.'],
+                    ['Mie Ayam', 'mie-ayam', 'Makanan Berat', 15000, 10000, 11, '21:00', 'Mie dengan potongan ayam kecap dan daun bawang.'],
                 ],
             ],
@@ -80,5 +83,13 @@ private function tokos(): array
                     ['Pisang Cokelat Keju', 'pisang-cokelat-keju', 'Makanan Ringan', 14000, 8000, 9, '21:00', 'Pisang goreng dengan cokelat dan keju parut.'],
                     ['Dorayaki', 'dorayaki', 'Roti dan Kue', 10000, 6000, 12, '20:30', 'Kue dadar lembut dengan isian manis.'],
-                    ['Nasi Ayam Telur Asin', 'nasi-ayam-telur-asin', 'Makanan Berat', 23000, 15000, 4, '21:00', 'Ayam goreng saus telur asin, nasi, dan tumis sayur.'],
+                ],
+            ],
+            [
+                'toko' => ['nama_toko' => 'Lauk Rumahan', 'alamat' => 'Kantin kampus, kios 9', 'kontak' => '0812 0000 0004', 'jam_buka' => '08.00-22.00', 'foto' => 'images/foods/telur-balado.webp'],
+                'makanans' => [
+                    ['Nasi Bakar', 'nasi-bakar', 'Makanan Berat', 16000, 9000, 10, '21:00', 'Nasi berbumbu dibungkus daun pisang lalu dibakar.'],
+                    ['Tempe Orek Cabai', 'tempe-orek', 'Makanan Berat', 10000, 6000, 12, '20:30', 'Tempe tumis manis pedas dengan cabai hijau dan merah.'],
+                    ['Telur Balado', 'telur-balado', 'Makanan Berat', 9000, 5000, 14, '20:30', 'Telur rebus dengan bumbu balado merah.'],
+                    ['Rice Bowl Sambal Matah', 'rice-bowl', 'Makanan Berat', 20000, 13000, 0, '21:00', 'Nasi, telur, dan sambal matah dengan bawang merah segar.'],
                 ],
             ],
````

</details>

**7.5 `resources/views/layouts/akun.blade.php`** (Layout, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -6,4 +6,6 @@
         <a href="{{ route('dasbor') }}" class="hover:underline">Dasbor</a>
         <a href="{{ route('pesanan-masuk.index') }}" class="hover:underline">Pesanan masuk</a>
+    @elseif (auth()->user()->role === 'admin')
+        <a href="{{ route('mitra.index') }}" class="hover:underline">Mitra toko</a>
     @else
         <a href="{{ route('pesanan.index') }}" class="hover:underline">Pesanan saya</a>
````

</details>

**7.6 `resources/views/mitra/form.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', $toko->exists ? 'Ubah mitra' : 'Tambah mitra')

@section('content')
<x-kelola :judul="$toko->exists ? 'Ubah mitra' : 'Tambah mitra'">
    <form method="post" action="{{ $toko->exists ? route('mitra.update', $toko) : route('mitra.store') }}" enctype="multipart/form-data" class="mx-auto grid max-w-3xl gap-x-10 gap-y-7 sm:grid-cols-2">
        @csrf
        @if ($toko->exists) @method('PUT') @endif

        <h2 class="judul-kecil sm:col-span-2">Data toko</h2>
        @foreach (['nama_toko' => 'Nama toko', 'alamat' => 'Alamat atau nomor kios', 'kontak' => 'Nomor kontak', 'jam_buka' => 'Jam buka, contoh 08.00-20.00'] as $name => $label)
            <label class="block">{{ $label }}
                <input class="field" name="{{ $name }}" value="{{ old($name, $toko->$name) }}" required>
                <x-galat :nama="$name" />
            </label>
        @endforeach
        <label class="block sm:col-span-2">{{ $toko->foto ? 'Ganti foto' : 'Foto toko' }} (JPG, PNG, atau WebP, maksimal 2 MB)
            <input class="field" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
            <x-galat nama="foto" />
        </label>

        @unless ($toko->exists)
            <h2 class="judul-kecil mt-4 sm:col-span-2">Akun penjual</h2>
            <label class="block">Nama penjual
                <input class="field" name="name" value="{{ old('name') }}" maxlength="100" required>
                <x-galat nama="name" />
            </label>
            <label class="block">Email untuk masuk
                <input class="field" type="email" name="email" value="{{ old('email') }}" autocomplete="off" required>
                <x-galat nama="email" />
            </label>
            <label class="block">Kata sandi awal, minimal 8 karakter
                <input class="field" type="password" name="password" minlength="8" autocomplete="new-password" required>
                <x-galat nama="password" />
            </label>
            <p class="self-end">Berikan email dan kata sandi ini ke penjual. Makanan dan QRIS diisi dari akun penjual.</p>
        @endunless

        <div class="flex flex-wrap items-center gap-6 sm:col-span-2">
            <button class="btn">{{ $toko->exists ? 'Simpan perubahan' : 'Tambah mitra' }}</button>
            <a href="{{ route('mitra.index') }}" class="tautan">Batal</a>
        </div>
    </form>
</x-kelola>
@endsection
````

</details>

**7.7 `resources/views/mitra/index.blade.php`** (Halaman, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
@extends('layouts.app')

@section('title', 'Mitra toko')

@section('content')
<x-kelola judul="Mitra toko" :keterangan="$tokos->total().' toko terdaftar'">
    <x-slot:aksi><a href="{{ route('mitra.create') }}" class="btn-miring">Tambah mitra</a></x-slot:aksi>

    <ul class="divide-y divide-navy/30">
        @forelse ($tokos as $toko)
            <li class="grid items-center gap-x-6 gap-y-3 py-5 first:pt-0 last:pb-0 sm:grid-cols-[8rem_1fr_auto]">
                @if ($toko->foto_url)
                    <img src="{{ $toko->foto_url }}" alt="" width="1200" height="900" loading="lazy" @class(['aspect-4/3 w-32 object-cover', 'grayscale' => $toko->trashed()])>
                @else
                    <span class="flex aspect-4/3 w-32 items-center justify-center bg-pink text-base">Belum ada foto</span>
                @endif
                <div>
                    <h2 class="text-xl font-bold">{{ $toko->nama_toko }}@if ($toko->trashed()) (nonaktif)@endif</h2>
                    <p>{{ $toko->alamat }}, {{ $toko->makanans_count }} makanan</p>
                    <p>{{ $toko->user->name }}, {{ $toko->user->email }}</p>
                </div>
                <div class="flex items-center gap-6">
                    @if ($toko->trashed())
                        <form method="post" action="{{ route('mitra.pulihkan', $toko->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn-garis">Aktifkan lagi</button>
                        </form>
                    @else
                        <a href="{{ route('mitra.edit', $toko) }}" class="btn-garis">Ubah</a>
                        <x-konfirmasi :id="'nonaktif-'.$toko->id" :action="route('mitra.destroy', $toko)" tombol="Nonaktifkan" ya="Ya, nonaktifkan" :judul="'Nonaktifkan '.$toko->nama_toko.'?'">
                            <p>Toko dan makanannya tidak tampil lagi. Riwayat pesanan tetap ada, dan toko bisa diaktifkan kembali.</p>
                        </x-konfirmasi>
                    @endif
                </div>
            </li>
        @empty
            <li>Belum ada mitra toko.</li>
        @endforelse
    </ul>
</x-kelola>
<div class="px-5">{{ $tokos->links() }}</div>
@endsection
````

</details>

**7.8 `tests/Feature/MitraTest.php`** (Test, Test, file baru)

<details><summary>Lihat kode</summary>

````php
<?php

namespace Tests\Feature;

use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MitraTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function data(array $ubah = []): array
    {
        return $ubah + [
            'nama_toko' => 'Kios Baru', 'alamat' => 'Kios 12', 'kontak' => '08123456789', 'jam_buka' => '08.00-16.00',
            'name' => 'Penjual Baru', 'email' => 'baru@kantinhemat.test', 'password' => 'rahasia123', 'role' => 'admin',
        ];
    }

    public function test_admin_menambah_mitra_dan_penjualnya_bisa_masuk(): void
    {
        $this->post('/login', ['email' => 'admin@kantinhemat.test', 'password' => 'password123'])->assertRedirect('/mitra');
        $this->get('/mitra')->assertOk()->assertSee('Lauk Rumahan');
        $this->get('/mitra/create')->assertOk();
        $this->post('/mitra', $this->data())->assertRedirect('/mitra')->assertSessionHasNoErrors();
        $this->assertSame('penjual', User::where('email', 'baru@kantinhemat.test')->value('role'));

        $this->post('/logout');
        $this->get('/toko')->assertSee('Kios Baru');
        $this->post('/login', ['email' => 'baru@kantinhemat.test', 'password' => 'rahasia123'])->assertRedirect('/dasbor');
        $this->get('/dasbor')->assertOk()->assertSee('Kios Baru');
    }

    public function test_ubah_nonaktifkan_dan_aktifkan(): void
    {
        $toko = Toko::where('nama_toko', 'Kuah Hangat')->first();
        $this->actingAs(User::where('role', 'admin')->first());

        $this->get("/mitra/{$toko->id}/edit")->assertOk();
        $this->put("/mitra/{$toko->id}", $this->data(['nama_toko' => 'Lauk Rumahan']))->assertSessionHasErrors('nama_toko');
        $this->put("/mitra/{$toko->id}", $this->data(['nama_toko' => 'Kuah Panas']))->assertSessionHasNoErrors();
        $this->delete("/mitra/{$toko->id}");
        $this->assertSoftDeleted($toko);
        $this->get('/mitra')->assertOk()->assertSee('nonaktif');
        $this->patch("/mitra/{$toko->id}/pulihkan");
        $this->assertNotSoftDeleted($toko);
        $this->assertSame('Kuah Panas', $toko->fresh()->nama_toko);
    }

    public function test_selain_admin_ditolak(): void
    {
        $this->get('/mitra')->assertRedirect('/login');
        foreach (['penjual', 'mahasiswa'] as $peran) {
            $this->actingAs(User::where('role', $peran)->first())->get('/mitra')->assertForbidden();
            $this->post('/mitra', $this->data())->assertForbidden();
        }
    }
}
````

</details>

**7.9 `tests/Feature/PerbaikanDasarTest.php`** (Test, Test, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -27,5 +27,5 @@ public function test_seeder_mengisi_kategori_dan_aman_dijalankan_dua_kali(): voi
         $this->seed();
 
-        $this->assertSame([5, 3, 16, 5], $jumlah);
+        $this->assertSame([5, 4, 16, 7], $jumlah);
         $this->assertSame($jumlah, [Kategori::count(), Toko::count(), Makanan::count(), User::count()]);
     }
````

</details>

### Kode Langkah 8: Harga diskon

**8.1 `app/Models/Makanan.php`** (Model, Backend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -45,4 +45,12 @@ public function toko()
     }
 
+    // Potongan harga dalam persen, dibulatkan ke bawah supaya tidak melebihkan.
+    public function getPersenDiskonAttribute(): int
+    {
+        return $this->harga_asli > 0
+            ? (int) floor(($this->harga_asli - $this->harga_diskon) / $this->harga_asli * 100)
+            : 0;
+    }
+
     // Benar bila jam sekarang sudah melewati batas pengambilan hari ini.
     public function lewatBatasAmbil(): bool
````

</details>

**8.2 `resources/css/app.css`** (CSS, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -10,4 +10,5 @@ @theme {
     --color-pink: #fdcfcf;
     --color-rose: #f5afaf;
+    --color-diskon: #c4121f;
     --font-script: 'Damion', 'Brush Script MT', cursive;
     --font-serif: 'Alegreya Variable', Georgia, serif;
````

</details>

**8.3 `resources/views/layouts/app.blade.php`** (Layout, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -4,5 +4,5 @@
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">
-    <meta name="description" content="Pesan makanan kantin kampus dengan harga hemat, lalu ambil sebelum batas jamnya.">
+    <meta name="description" content="Beli makanan layak konsumsi yang belum terjual dari kantin dan warung sekitar kampus dengan harga diskon, lalu ambil di tempat.">
     <meta name="theme-color" content="#110983">
 
@@ -19,5 +19,5 @@
         <a href="{{ route('home') }}" class="block leading-tight">
             <span class="judul-kecil">KantinHemat.</span>
-            <span class="hidden text-base sm:block">Makanan kantin, harga hemat</span>
+            <span class="hidden text-base sm:block">Makanan layak, harga diskon</span>
         </a>
````

</details>

**8.4 `resources/views/layouts/footer.blade.php`** (Layout, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -3,6 +3,6 @@
         <div class="max-w-md">
             @guest
-                <h2 class="judul">Punya kios di kantin?</h2>
-                <p class="mt-6">Daftarkan toko, pasang makanan yang masih tersedia hari ini, dan terima pesanan dari mahasiswa.</p>
+                <h2 class="judul">Masih ada makanan tersisa?</h2>
+                <p class="mt-6">Daftarkan kantin, warung, atau usaha makananmu. Jual makanan yang belum habis dengan harga diskon sebelum terbuang.</p>
                 <a href="{{ route('register', ['peran' => 'penjual']) }}" class="btn mt-8">Daftar sebagai penjual</a>
             @else
````

</details>

**8.5 `resources/views/components/harga.blade.php`** (Komponen, Frontend, file baru)

<details><summary>Lihat kode</summary>

````blade
{{-- Label harga: harga asli dicoret hitam, harga diskon merah, dan persen hemat. --}}
@props(['makanan', 'besar' => false])
@php($persen = $makanan->persen_diskon)

<span {{ $attributes->class(['inline-flex flex-wrap items-center justify-center gap-x-3 gap-y-1 bg-white', $besar ? 'px-5 py-4' : 'px-3 py-2']) }}>
    @if ($persen > 0)
        <s @class(['text-black decoration-black decoration-2', $besar ? 'text-2xl' : 'text-base'])><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
    @endif
    <span @class(['harga text-diskon', 'text-5xl' => $besar])><span class="sr-only">Harga diskon </span>@rupiah($makanan->harga_diskon)</span>
    @if ($persen > 0)
        <span @class(['whitespace-nowrap bg-diskon px-2 font-bold text-white', $besar ? 'text-lg' : 'text-sm'])>Hemat {{ $persen }}%</span>
    @endif
</span>
````

</details>

**8.6 `resources/views/components/kartu-makanan.blade.php`** (Komponen, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -22,12 +22,7 @@
     @endif
 
-    <p class="mt-2 flex flex-wrap items-baseline justify-center gap-x-3">
-        <span class="harga">@rupiah($makanan->harga_diskon)</span>
-        @if ($makanan->harga_asli > $makanan->harga_diskon)
-            <s class="text-base opacity-75"><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
-        @endif
-    </p>
+    <p class="mt-3"><x-harga :makanan="$makanan" /></p>
 
-    <p class="mt-1 text-base">
+    <p class="mt-2 text-base">
         @if ($makanan->stok > 0)
             <span class="inline-block">Sisa {{ $makanan->stok }},</span>
````

</details>

**8.7 `resources/views/home.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -30,6 +30,6 @@ class="absolute -right-24 bottom-6 w-48 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)
 
     <div class="relative mx-auto max-w-xl pb-32 pt-44 text-center sm:pb-40 sm:pt-56 lg:py-0">
-        <h2 class="judul">Masih enak,<br>lebih hemat</h2>
-        <p class="mt-10">KantinHemat mempertemukan mahasiswa dengan makanan kantin yang masih tersedia hari ini. Harganya dipotong, stoknya terlihat, dan makanannya diambil langsung di kios sebelum batas jamnya.</p>
+        <h2 class="judul">Masih layak,<br>lebih hemat</h2>
+        <p class="mt-10">Di akhir hari, kantin dan warung sekitar kampus sering masih punya makanan layak konsumsi yang belum terjual. Daripada terbuang, makanan itu dijual di sini dengan harga diskon. Mahasiswa makan lebih murah, penjual tetap mendapat pemasukan, dan makanannya diambil langsung di tempat.</p>
         <a href="#cara-pesan" class="mt-10 inline-block tracking-[.14em] hover:underline">Cara pesan &gt;</a>
     </div>
@@ -41,5 +41,5 @@ class="absolute -right-24 bottom-6 w-48 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)
         <div class="mx-auto max-w-3xl text-center">
             <h2 class="judul">Paling hemat hari ini</h2>
-            <p class="mt-7">Potongan harga terbesar yang stoknya masih ada.</p>
+            <p class="mt-7">Makanan yang belum terjual hari ini, dengan potongan harga terbesar.</p>
         </div>
 
@@ -89,5 +89,5 @@ class="absolute -right-24 bottom-6 w-48 drop-shadow-[14px_14px_0_rgb(0_0_40/.45)
     <ol class="mx-auto mt-14 grid max-w-6xl gap-10 sm:grid-cols-2 lg:grid-cols-4">
         @foreach ([
-            ['Pilih makanan', 'Cari di katalog, lalu cek harga, sisa stok, dan batas jam pengambilan.'],
+            ['Pilih makanan', 'Cari di katalog, lalu cek harga diskon, sisa stok, dan batas jam pengambilan.'],
             ['Tentukan jumlah', 'Total harga dihitung otomatis. Periksa lagi sebelum mengirim pesanan.'],
             ['Tunggu disiapkan', 'Penjual mengubah status menjadi siap diambil saat makananmu sudah ada.'],
````

</details>

**8.8 `resources/views/makanan/index.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -7,5 +7,5 @@
     <div class="mx-auto max-w-xl text-center">
         <h1 class="judul">Makanan hari ini</h1>
-        <p class="mt-6">Pesan di sini, lalu ambil di kios sebelum batas jamnya.</p>
+        <p class="mt-6">Makanan layak konsumsi yang belum terjual hari ini, dengan harga diskon. Pesan di sini, lalu ambil di tempat.</p>
     </div>
````

</details>

**8.9 `resources/views/makanan/mine.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -18,5 +18,5 @@
                     <h2 class="text-xl font-bold">{{ $makanan->nama_makanan }}</h2>
                     <p>{{ $makanan->kategori->nama_kategori }}, ambil sebelum {{ str_replace(':', '.', substr($makanan->batas_jam_ambil, 0, 5)) }}</p>
-                    <p>@rupiah($makanan->harga_diskon) <s class="text-base">@rupiah($makanan->harga_asli)</s>, {{ $makanan->stok > 0 ? 'stok '.$makanan->stok : 'stok habis' }}</p>
+                    <p><s class="text-base text-black">@rupiah($makanan->harga_asli)</s> <strong class="text-diskon">@rupiah($makanan->harga_diskon)</strong>, {{ $makanan->stok > 0 ? 'stok '.$makanan->stok : 'stok habis' }}</p>
                 </div>
                 <div class="flex items-center gap-6">
````

</details>

**8.10 `resources/views/makanan/show.blade.php`** (Halaman, Frontend, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -36,10 +36,5 @@
             <h1 class="judul mt-3">{{ $makanan->nama_makanan }}</h1>
 
-            <p class="mt-8 flex flex-wrap items-baseline gap-x-5">
-                <span class="harga text-5xl">@rupiah($makanan->harga_diskon)</span>
-                @if ($makanan->harga_asli > $makanan->harga_diskon)
-                    <s class="text-xl"><span class="sr-only">Harga asli </span>@rupiah($makanan->harga_asli)</s>
-                @endif
-            </p>
+            <p class="mt-8"><x-harga :makanan="$makanan" besar /></p>
             @if ($makanan->harga_asli > $makanan->harga_diskon)
                 <p class="mt-2">Hemat @rupiah($makanan->harga_asli - $makanan->harga_diskon) per porsi</p>
````

</details>

**8.11 `tests/Feature/TampilanTest.php`** (Test, Test, ubah sebagian)

<details><summary>Lihat kode</summary>

````diff
@@ -54,3 +54,17 @@ public function test_halaman_kelola_terbuka_untuk_penjual(): void
         }
     }
+
+    public function test_harga_asli_dicoret_dan_harga_diskon_terlihat(): void
+    {
+        $this->seed();
+        $makanan = Makanan::where('nama_makanan', 'Nasi Ayam Bakar')->first(); // 22.000 menjadi 14.000
+
+        foreach (['/', '/makanan?q=Nasi+Ayam+Bakar', "/makanan/{$makanan->id}"] as $url) {
+            $this->get($url)->assertSeeInOrder(['<s ', 'Rp22.000</s>', 'text-diskon', 'Rp14.000', 'Hemat 36%'], false);
+        }
+
+        // Tanpa potongan harga, tidak ada harga yang dicoret.
+        $makanan->update(['harga_diskon' => 22000]);
+        $this->get("/makanan/{$makanan->id}")->assertDontSee('</s>', false)->assertDontSee('Hemat 0%');
+    }
 }
````

</details>
