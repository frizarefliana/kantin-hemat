# Pembagian Tugas

Kode lengkap sudah tersedia dalam 8 branch bertumpuk, satu untuk tiap modul. Kode itu ditulis dengan bantuan AI dan commit-nya tercatat atas nama Claude. Tiap anggota tetap perlu menguji, memahami, dan menyesuaikan modulnya, karena merekalah yang akan mempresentasikannya. Periksa juga aturan dosen tentang penggunaan AI.

## Ringkasan

| Urutan | Branch | Penanggung jawab | Isi | Pemeriksa |
|---|---|---|---|---|
| 1 | `feature/perbaikan-dasar` | Friza | Perbaikan bug, data contoh, bahasa Indonesia | Elsa |
| 2 | `feature/modul-frontend` | Rara | Tampilan Wix, foto, homepage, komponen | Friza |
| 3 | `feature/modul-pesanan` | Asmara | Pesanan, stok, dashboard | Elsa |
| 4 | `feature/kategori-dan-api` | Elsa (kategori), Friza (API) | CRUD kategori dan API | Asmara |
| 5 | `feature/dokumentasi` | Friza | README dan dokumen | Rara |
| 6 | `feature/pembayaran` | Asmara | Tunai, QRIS, dan pencatatan pembayaran | Friza |
| 7 | `feature/mitra-toko` | Friza | CRUD mitra toko untuk admin, 4 toko contoh | Asmara |
| 8 | `feature/harga-diskon` | Rara | Label harga diskon dan teks tujuan KantinHemat | Elsa |

## 1. Friza Refliana Muflih: koordinator, toko, autentikasi, API

**File:** `AuthController`, `TokoController`, `MitraController`, `mitra/`, `Api/KatalogController`, `MakananResource`, `Toko.php`, `User.php`, `Role.php`, `routes/`, `DemoSeeder`, `lang/id/`

- [ ] Ambil kode dari bundle dan push branch 1
- [ ] Buka Pull Request sesuai urutan dan gabungkan satu per satu
- [ ] Ganti nama toko, alamat, dan kontak contoh di `DemoSeeder`
- [ ] Coba keempat endpoint API di browser atau Postman
- [ ] Coba tambah, ubah, nonaktifkan, dan aktifkan mitra toko lewat akun admin
- [ ] Tambahkan mitra toko asli bila sudah ada

**Perlu bisa menjelaskan:** CRUD toko, perbedaan peran admin dan penjual, pembatasan akses menurut peran, soft delete toko, dan bentuk jawaban API.

## 2. Elsa Yulianti: makanan dan kategori

**File:** `MakananController`, `KategoriController`, `Makanan.php`, `Kategori.php`, `makanan/form`, `makanan/mine`, `kategori/index`

- [ ] Periksa nama, harga, dan deskripsi 16 makanan contoh
- [ ] Uji tambah, ubah, dan hapus makanan, termasuk upload foto lebih dari 2 MB
- [ ] Uji kategori: yang dipakai toko lain tidak bisa diubah, yang masih dipakai tidak bisa dihapus
- [ ] Tambahkan test untuk upload foto

**Perlu bisa menjelaskan:** validasi harga dan stok, serta alasan kategori yang dipakai dilindungi.

## 3. Rara: frontend dan UI/UX

**File:** `resources/css/app.css`, `resources/js/app.js`, `layouts/`, `components/`, `home.blade.php`, `config/galeri.php`, `public/images/`

- [ ] Bandingkan homepage dengan referensi Wix dan catat yang ingin diubah
- [ ] Coba di HP sungguhan, bukan hanya di laptop
- [ ] Sesuaikan teks homepage dengan gaya kelompok

**Perlu bisa menjelaskan:** warna dan font dari referensi, komponen `x-kartu-makanan`, dan perubahan layout di HP.

## 4. Asmara Mawaddah: pesanan

**File:** `PesananController`, `PesananMasukController`, `DasborController`, `Services/LayananPesanan.php`, `Enums/StatusPesanan.php`, `Enums/MetodeBayar.php`, `components/qris`, `Pesanan.php`, `pesanan/`, `dasbor/`

- [ ] Uji alur lengkap dengan dua browser: satu mahasiswa, satu penjual
- [ ] Uji pembatalan dan pastikan stok kembali satu kali
- [ ] Uji pembayaran tunai (cek kembalian) dan QRIS
- [ ] Baca `LayananPesanan.php` sampai paham tiap langkahnya

**Perlu bisa menjelaskan:** transaction, penguncian baris, alasan harga disimpan di pesanan, dan cara mencegah stok negatif.

## Aturan aplikasi

Tiga baris pertama sudah diputuskan kelompok. Sisanya usulan yang masih bisa diubah.

| Aturan | Pilihan saat ini |
|---|---|
| Pembayaran | Di kios, tunai atau QRIS. Penjual mencatatnya di web, termasuk yang tunai |
| Pesanan dibatalkan | Tidak dihapus, tetap ada di riwayat mahasiswa dan penjual |
| Database | SQLite, sesuai repository |
| Mahasiswa membatalkan | Hanya saat status Menunggu |
| Penjual membatalkan | Saat Menunggu atau Siap diambil |
| Mitra toko | Ditambah admin, atau penjual mendaftar sendiri. Satu akun penjual untuk satu toko |
| Kategori | Semua penjual boleh menambah |
| Toko atau makanan dengan pesanan berjalan | Tidak bisa dihapus |

## Aturan bekerja bersama

1. Satu file punya satu pemilik. Minta pemiliknya bila perlu mengubah.
2. `routes/web.php` dan `layouts/app.blade.php` sering dipakai bersama, jadi beri tahu grup sebelum mengubah.
3. Migration yang sudah digabung tidak diubah. Buat migration baru.
4. `php artisan test` harus lulus sebelum Pull Request.
5. Jangan force push, `reset --hard`, atau menghapus branch orang lain.
