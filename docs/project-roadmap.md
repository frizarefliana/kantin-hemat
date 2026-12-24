# Urutan Pengerjaan

## Status

| Tahap | Status |
|---|---|
| 1. Audit | Selesai |
| 2. Pembagian tugas | Selesai, menunggu persetujuan kelompok |
| 3. Foto | Selesai: 16 foto makanan dan hero |
| 4. Frontend | Kode selesai, menunggu pemeriksaan Rara |
| 5. Backend | Kode selesai, menunggu pemeriksaan pemilik modul |
| 6. Integrasi | **Berikutnya** |
| 7. Testing oleh kelompok | Belum |
| 8. Finalisasi | Belum |

## Langkah 1: Friza mengambil kode

Taruh `kantinhemat-branch-baru.bundle` di sebelah folder proyek, lalu dari dalam folder proyek:

```bash
git status                      # harus bersih, commit dulu bila ada perubahan
git checkout main
git pull origin main
git fetch ../kantinhemat-branch-baru.bundle "refs/heads/feature/*:refs/heads/feature/*"
git branch                      # delapan branch baru muncul
git push origin feature/perbaikan-dasar feature/modul-frontend feature/modul-pesanan feature/kategori-dan-api feature/dokumentasi feature/pembayaran feature/mitra-toko feature/harga-diskon
```

`main` tidak berubah oleh langkah ini. Bila bundle sebelumnya sudah pernah diambil, perintah yang sama hanya menambah branch yang belum ada.

## Langkah 2: tiap anggota menguji modulnya

```bash
git fetch origin
git checkout feature/modul-pesanan     # ganti dengan branch masing-masing
composer install
npm install
php artisan migrate:fresh --seed     # menghapus data lokal di laptop, lalu mengisi data contoh
npm run build
php artisan serve
```

Branch tersusun bertumpuk, jadi branch nomor 3 sudah berisi nomor 1 dan 2. Kerjakan daftar centang di `pembagian-tugas.md`, lalu commit perbaikan di branch sendiri.

## Langkah 3: gabungkan sesuai urutan

| Urutan | Pull Request ke `main` | Syarat sebelum digabung |
|---|---|---|
| 1 | `feature/perbaikan-dasar` | Seeder berjalan, test lulus |
| 2 | `feature/modul-frontend` | Rara sudah mencoba di HP |
| 3 | `feature/modul-pesanan` | Asmara sudah mencoba alur lengkap |
| 4 | `feature/kategori-dan-api` | Elsa dan Friza sudah mencoba |
| 5 | `feature/dokumentasi` | Semua sudah membaca |
| 6 | `feature/pembayaran` | Asmara sudah mencoba tunai dan QRIS |
| 7 | `feature/mitra-toko` | Friza sudah menambah satu toko percobaan |
| 8 | `feature/harga-diskon` | Rara sudah memeriksa tampilan harga |

Gunakan **Create a merge commit**, bukan Squash, karena branch-nya bertumpuk. Bila ada anggota yang menambah commit di branch bawah, branch di atasnya perlu `git merge origin/main` setelah penggabungan.

## Langkah 4: testing bersama

- [ ] Register, login, logout untuk kedua peran
- [ ] Mahasiswa membuka `/dasbor` dan penjual membuka `/akun`: harus ditolak (403)
- [ ] Pesan, siap diambil, terima pembayaran tunai, selesai
- [ ] Ulangi dengan QRIS
- [ ] Admin menambah mitra, lalu penjual barunya masuk
- [ ] Pesan lalu batalkan, periksa stok
- [ ] Pesan melebihi stok
- [ ] Upload foto yang terlalu besar dan file bukan gambar
- [ ] API di `/api/makanan`
- [ ] Tampilan di HP masing-masing

## Langkah 5: persiapan presentasi

1. Pasang proyek dari nol di laptop presentasi mengikuti README.
2. Isi data toko final. Bila ada toko yang punya QRIS resmi, unggah gambarnya.
3. Jalankan `npm run build` saat ada internet.
4. Latihan alur: mahasiswa memesan, penjual menyiapkan, mahasiswa mengambil.

## Hasil pengujian sejauh ini

| Pengujian | Hasil |
|---|---|
| `php artisan test` | 39 lulus, 247 assertion (SQLite) |
| Migration dan seeder | Berhasil di SQLite dan MariaDB 10.11 |
| 20 pembeli bersamaan untuk 5 porsi | Tepat 5 pesanan, stok 0, di kedua database |
| Form yang sama dikirim 8 kali bersamaan | 1 pesanan |
| Pembatalan yang sama dikirim 8 kali bersamaan | Stok kembali 1 kali |
| Alur browser: masuk, pesan, siap, selesai, upload, hapus | Berhasil |
| Alur pembayaran tunai dan QRIS di browser | Berhasil, kembalian benar |
| Lebar 1440, 768, 390, 360 px, semua halaman utama | Tidak ada horizontal overflow |
| Lebar 1366 px | Halaman publik diperiksa |

Catatan: `TokoTest` memakai alamat tetap `/toko/1`, sehingga test itu gagal bila seluruh test dijalankan di MariaDB. Ini kelemahan test, bukan aplikasi. `phpunit.xml` proyek memakai SQLite, jadi tidak berpengaruh sehari-hari.

## Yang belum ada

- Konfirmasi QRIS otomatis. Penjual memeriksa uang masuk di aplikasi pembayarannya sendiri.
- Lupa kata sandi dan verifikasi email.
- Notifikasi. Status baru terlihat setelah halaman dimuat ulang.
- Penjual belum bisa melihat laporan penjualan selain total hari ini.
- Pengujian di HP sungguhan dan browser selain Chrome.
