# Pembagian Tugas

Kode lengkap sudah tersedia dalam 5 branch bertumpuk, satu untuk tiap modul. Kode itu ditulis dengan bantuan AI dan commit-nya tercatat atas nama Claude. Tiap anggota tetap perlu menguji, memahami, dan menyesuaikan modulnya, karena merekalah yang akan mempresentasikannya. Periksa juga aturan dosen tentang penggunaan AI.

## Ringkasan

| Urutan | Branch | Penanggung jawab | Isi | Pemeriksa |
|---|---|---|---|---|
| 1 | `feature/perbaikan-dasar` | Friza | Perbaikan bug, data contoh, bahasa Indonesia | Elsa |
| 2 | `feature/modul-frontend` | Rara | Tampilan Wix, foto, homepage, komponen | Friza |
| 3 | `feature/modul-pesanan` | Asmara | Pesanan, stok, dashboard | Elsa |
| 4 | `feature/kategori-dan-api` | Elsa (kategori), Friza (API) | CRUD kategori dan API | Asmara |
| 5 | `feature/dokumentasi` | Friza | README dan dokumen | Rara |

## 1. Friza Refliana Muflih: koordinator, toko, autentikasi, API

**File:** `AuthController`, `TokoController`, `Api/KatalogController`, `MakananResource`, `Toko.php`, `User.php`, `Role.php`, `routes/`, `DemoSeeder`, `lang/id/`

- [ ] Ambil kode dari bundle dan push branch 1
- [ ] Buka Pull Request sesuai urutan dan gabungkan satu per satu
- [ ] Ganti nama toko, alamat, dan kontak contoh di `DemoSeeder`
- [ ] Coba keempat endpoint API di browser atau Postman
- [ ] Tentukan database yang dipakai saat presentasi

**Perlu bisa menjelaskan:** pembatasan akses menurut peran, soft delete toko, dan bentuk jawaban API.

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
- [ ] Periksa keempat foto yang ditahan bersama kelompok (lihat `image-assets.md`)
- [ ] Sesuaikan teks homepage dengan gaya kelompok

**Perlu bisa menjelaskan:** warna dan font dari referensi, komponen `x-kartu-makanan`, dan perubahan layout di HP.

## 4. Asmara Mawaddah: pesanan

**File:** `PesananController`, `PesananMasukController`, `DasborController`, `Services/LayananPesanan.php`, `Enums/StatusPesanan.php`, `Pesanan.php`, `pesanan/`, `dasbor/`

- [ ] Uji alur lengkap dengan dua browser: satu mahasiswa, satu penjual
- [ ] Uji pembatalan dan pastikan stok kembali satu kali
- [ ] Baca `LayananPesanan.php` sampai paham tiap langkahnya
- [ ] Putuskan bersama kelompok aturan yang bertanda di bawah

**Perlu bisa menjelaskan:** transaction, penguncian baris, alasan harga disimpan di pesanan, dan cara mencegah stok negatif.

## Aturan yang saya tetapkan dan perlu disetujui kelompok

| Aturan | Pilihan saat ini |
|---|---|
| Pembayaran | Di kios saat mengambil, tidak ada pembayaran online |
| Mahasiswa membatalkan | Hanya saat status Menunggu |
| Penjual membatalkan | Saat Menunggu atau Siap diambil |
| Hapus pesanan | Tidak ada. Pesanan dibatalkan, bukan dihapus, supaya riwayat utuh. Ini berbeda dari rencana awal di `modul-asmara.md` |
| Kategori | Semua penjual boleh menambah |
| Toko atau makanan dengan pesanan berjalan | Tidak bisa dihapus |

## Aturan bekerja bersama

1. Satu file punya satu pemilik. Minta pemiliknya bila perlu mengubah.
2. `routes/web.php` dan `layouts/app.blade.php` sering dipakai bersama, jadi beri tahu grup sebelum mengubah.
3. Migration yang sudah digabung tidak diubah. Buat migration baru.
4. `php artisan test` harus lulus sebelum Pull Request.
5. Jangan force push, `reset --hard`, atau menghapus branch orang lain.
