# Urutan Pengerjaan

## Status

| Tahap | Status |
|---|---|
| 1. Audit | Selesai |
| 2. Pembagian tugas | Selesai, menunggu persetujuan kelompok |
| 3. Foto | Selesai: 16 foto makanan dan hero |
| 4. Frontend | Kode selesai, menunggu pemeriksaan Asmara |
| 5. Backend | Kode selesai, menunggu pemeriksaan pemilik modul |
| 6. Integrasi | **Berikutnya** |
| 7. Testing oleh kelompok | Belum |
| 8. Finalisasi | Belum |

## Langkah kerja

Urutan, perintah, dan pemeriksaan tiap langkah ada di [pembagian-tugas.md](pembagian-tugas.md).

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
