# Audit Proyek KantinHemat

Tanggal audit: 24 Desember 2026
Commit yang diaudit: `9f21206` (branch `main`)
**Dokumen ini mencatat kondisi sebelum pengembangan.** Bug 1 sampai 5 sudah diperbaiki di branch `feature/perbaikan-dasar`. Kondisi terbaru ada di `project-roadmap.md`.

Sifat audit: hanya membaca. Tidak ada kode di repository yang diubah. Semua pengujian dijalankan di salinan terpisah.

## 1. Ringkasan

| Modul | Penanggung jawab | Kondisi |
|---|---|---|
| Autentikasi dan role | Friza | Berfungsi |
| Toko | Friza | Berfungsi, tetapi halaman detail toko belum menampilkan makanan |
| Makanan | Elsa | Berfungsi, tetapi belum punya automated test |
| Kategori | Elsa | Baru tabel, model, dan seeder. CRUD belum ada |
| Pesanan | Asmara | Baru dokumen rencana. Kode belum ada |
| Frontend sesuai Wix | Asmara | Belum ada branch atau commit |
| API | - | Belum ada |
| Dashboard mahasiswa | - | Belum ada |
| Dashboard penjual | - | Baru halaman "Toko saya" dan "Makanan saya" |

## 2. Teknologi yang dipakai

- Laravel 13 (`^13.17`), PHP `^8.3`
- Blade dan Tailwind CSS 4 lewat Vite 8
- Font Anton dan Work Sans, diunduh dari fonts.bunny.net saat build
- Database di `.env.example`: **SQLite**
- PHPUnit 12

## 3. Fitur yang sudah berfungsi

Terbukti lewat uji otomatis, kecuali yang bertanda (kode) yang hanya dibaca dari kode.

- Register, login, logout, dan pembatasan percobaan login 5 kali per menit (kode).
- Role `mahasiswa` dan `penjual`. Mahasiswa yang membuka halaman penjual mendapat 403.
- Tambah, ubah, hapus, dan pulihkan toko. Satu penjual punya satu toko.
- Tambah, ubah, dan hapus makanan, termasuk upload foto.
- Katalog, pencarian, filter kategori, dan detail makanan.
- Penjual tidak bisa membuka, mengubah, atau menghapus makanan toko lain (403).
- Validasi: harga diskon tidak boleh melebihi harga asli, stok tidak boleh negatif, file non-gambar ditolak, dan ukuran foto maksimal 2 MB (kode).
- Makanan dari toko yang sudah dihapus otomatis hilang dari katalog.
- Password di-hash dan proteksi CSRF bawaan Laravel tidak dimatikan (kode).

## 4. Fitur yang belum ada

1. Seluruh modul pesanan: tabel, model, controller, halaman, stok otomatis, pembatalan.
2. Tombol pesan di detail makanan.
3. Homepage. Saat ini `/` hanya menampilkan daftar toko.
4. Desain sesuai referensi Wix, galeri, dan footer.
5. CRUD kategori.
6. API endpoint. `routes/api.php` belum ada.
7. Dashboard dan profil mahasiswa.
8. Daftar pesanan masuk untuk penjual.
9. README proyek. Isinya masih bawaan Laravel.

## 5. Bug yang ditemukan

| No | Bug | Dampak | Lokasi | Prioritas |
|---|---|---|---|---|
| 1 | `php artisan db:seed` tidak mengisi kategori karena `KategoriSeeder` tidak dipanggil | Pada instalasi baru, pilihan kategori kosong sehingga penjual **tidak bisa menambah makanan** | `database/seeders/DatabaseSeeder.php` | Tinggi |
| 2 | Halaman detail toko tidak menampilkan makanan toko itu | Pembeli tidak bisa melihat menu dari halaman toko | `TokoController@show`, `toko/show.blade.php` | Tinggi |
| 3 | `/makanan?q[]=a` dan `/toko?q[]=a` menghasilkan error 500 | Error server dari URL yang diubah manual | `MakananController@index`, `TokoController@index` | Sedang |
| 4 | `db:seed` yang dijalankan dua kali gagal karena email `test@example.com` harus unik | Mengganggu setup anggota | `DatabaseSeeder.php` | Rendah |
| 5 | Pencarian toko dengan kata `0` menampilkan semua toko | Hasil pencarian salah | `TokoController@index` | Rendah |
| 6 | Ada baris kosong sebelum `<?php` di migration kategori dan makanan | Migration tetap berjalan, tetapi mencetak baris kosong | 2 file migration | Rendah |

Bug nomor 6 cukup dicatat. Migration yang sudah dijalankan anggota lain sebaiknya tidak disentuh hanya untuk kerapian.

## 6. Struktur database

```
users (role: mahasiswa | penjual)
  └─ 1:1  tokos       (user_id unik, soft delete)
            └─ 1:N  makanans   (soft delete)
kategoris
  └─ 1:N  makanans    (kategori yang masih dipakai tidak bisa dihapus)
pesanans              BELUM ADA
```

- Foreign key, tipe harga `decimal(12,2)`, dan stok `unsigned` sudah tepat.
- Relasi yang belum ada: `User hasMany Pesanan` dan `Makanan hasMany Pesanan`.
- Semua migration berhasil dijalankan di **SQLite** dan **MariaDB 10.11**, dan rollback berhasil di MariaDB.

**Perlu diputuskan kelompok:** brief menyebut MySQL/MariaDB, sedangkan repository memakai SQLite. Konfigurasi belum saya ubah.

## 7. Kondisi Git

| Branch | Isi | Status |
|---|---|---|
| `main` | Gabungan semua pekerjaan | Aktif, 11 commit |
| `feature/modul-toko` | Autentikasi dan toko (Friza) | Sudah masuk `main` |
| `feature/modul-makanan` | Makanan dan kategori (Elsa) | Sudah masuk `main` |
| `feature/rencana-modul-toko` | Dokumen rencana (Friza) | Sudah masuk `main` |
| `feature/rencana-modul-makanan` | Dokumen rencana (Elsa) | Sudah masuk `main` |
| `feature/rencana-modul-pesanan` | Dokumen rencana (Asmara) | Sudah masuk `main` |

- Tidak ada pekerjaan di remote yang belum digabung.
- Pekerjaan yang masih ada di laptop anggota dan belum di-push tidak bisa terlihat dari sini.
- `package-lock.json` tidak ada di repository, sehingga versi paket frontend tiap laptop bisa berbeda.
- `.env` tidak ikut masuk repository, dan tidak ditemukan credential.

## 8. Risiko integrasi

1. **File bersama.** `layouts/app.blade.php`, `routes/web.php`, `app.css`, dan `Toko.php` sudah pernah diubah lebih dari satu orang atau akan segera begitu.
2. **Asmara dan Elsa** akan sama-sama menyentuh `makanan/index` dan `makanan/show`.
3. **Asmara bergantung pada Elsa** karena tombol pesan ada di detail makanan dan stok ada di tabel makanan.
4. **Tema visual berubah total.** Tema sekarang krem dan merah dengan Anton, sedangkan Wix biru tua dan merah muda dengan font script.

## 9. Hasil pengujian

| Pengujian | Hasil |
|---|---|
| `php artisan test` (test bawaan repository) | 5 lulus, 18 assertion |
| Uji tambahan sementara, 13 kasus | 5 lulus, 8 gagal. Yang gagal adalah bug 1-5 (6 kasus) serta API dan tabel pesanan yang memang belum ada |
| Migration | Migrate berhasil di SQLite dan MariaDB, rollback berhasil di MariaDB |
| Layar 1440, 1366, 768, 390, 360 px di 6 halaman publik | Tidak ada horizontal overflow atau gambar rusak |
| `npm run build` | Gagal di lingkungan audit karena akses ke fonts.bunny.net diblokir. Berhasil setelah font diganti paket lokal **di salinan uji** |

Di layar 390 px, tombol Register turun ke baris kedua navbar.

**Belum diuji:** upload foto lewat browser, halaman penjual di berbagai ukuran layar, dan pemeriksaan keamanan paket Composer (server Packagist tidak terjangkau).

## 10. Rekomendasi urutan

1. Perbaiki bug 1 dan 2.
2. Bangun modul pesanan, karena ini fungsi inti yang belum ada.
3. Proses foto bersamaan dengan pengerjaan layout Wix.
4. Tambahkan API, CRUD kategori, dan dashboard.
5. Integrasi, pengujian, lalu dokumentasi.
