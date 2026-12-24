# Analisis Desain Referensi Wix `wh-1155`

Template dibuka dan diamati langsung pada 24 Desember 2026: halaman Home, Menu, About, dan Visit Us, ditambah tampilan seluler.

## 1. Identitas

- ID: `wh-1155`
- Nama di Wix: Toko Roti (Hangat)
- Merek contoh: "Courante. Artisanal Bakery & Bakehouse"
- URL: https://id.wix.com/website-template/view/html/wh-1155
- Situs demo: https://www.wix.com/demone2/wh-bakery

## 2. Karakter desain

Berani, hangat, dan ceria. Latar biru tua polos dipadukan dengan merah muda lembut. Judul memakai tulisan sambung besar, dan foto makanan **tanpa latar belakang** "melayang" di atas warna polos.

## 3. Warna

Nilai diambil dari piksel screenshot, bukan dari kode sumber, sehingga bisa meleset tipis.

| Warna | Kode | Dipakai untuk |
|---|---|---|
| Biru tua | `#110983` | Latar utama, teks di area terang |
| Merah muda | `#FDCFCF` | Judul hero, panel produk, footer |
| Merah muda tua | `#F5AFAF` | Menu samping, strip bawah footer |
| Putih | `#FFFFFF` | Tombol, teks di atas biru, kartu |

## 4. Tipografi

| Peran | Yang terlihat |
|---|---|
| Judul dan harga | Script/tulisan sambung, tebal garis seragam, ujung membulat, miring |
| Teks isi | Serif dengan angka gaya lama |
| Tombol dan tautan | Serif yang sama dengan jarak huruf lebar |

Nama font tidak tertulis di halaman. Setelah dibandingkan berdampingan dengan sekitar 50 font script dan 30 font serif gratis, yang dipakai adalah **Damion** untuk judul (bentuk hurufnya sama sejauh terlihat) dan **Alegreya** untuk teks (paling mendekati, bukan kepastian).

## 5. Struktur homepage

1. **Header**: logo di kiri, ikon menu dua garis di tengah. Tetap terlihat saat halaman digulir.
2. **Hero**: judul raksasa hampir selebar layar. Croissant, cinnamon roll, cookie, dan pretzel tersebar, sebagian terpotong tepi layar. Tombol putih miring sekitar 4 derajat menimpa judul.
3. **Cerita singkat**: judul, paragraf, dan tautan di tengah, menyambung dengan hero.
4. **Produk**: panel merah muda dengan lekukan setengah lingkaran di tepi atas. Ada 4 produk sebaris, lalu tombol miring di tepi bawah panel.
5. **Testimoni**: kutipan besar di tengah.
6. **Galeri**: deretan foto setinggi sama dengan lebar berbeda-beda, dengan panah kiri dan kanan.
7. **Footer**: latar merah muda, lekukan setengah lingkaran, form newsletter, kontak, tautan, logo besar, dan strip bawah.

## 6. Halaman lain

- **Menu**: latar biru, judul kategori merah muda, 4 kolom berisi foto, nama, deskripsi, dan harga.
- **About**: kartu putih berlekuk, foto dengan sudut terpotong, kutipan besar.
- **Visit Us**: dua panel (putih dan merah muda) serta form dengan garis bawah saja.

## 7. Komponen dan ukuran (viewport 1440 px)

| Komponen | Pengamatan |
|---|---|
| Tombol | Kotak putih tanpa sudut membulat, teks biru, miring sekitar 4 derajat |
| Panel produk | Jarak ke tepi layar sekitar 55 px |
| Lekukan | Diameter sekitar 110 px |
| Kartu produk | Tanpa bingkai, foto sekitar 235 px, teks di tengah |
| Galeri | Tinggi sekitar 312 px, jarak antarfoto 24 px |
| Menu samping | Muncul dari kanan selebar sepertiga layar, daftar menu di kartu putih bertepi bergerigi seperti struk |
| Input form | Hanya garis bawah |

**Interaksi yang terlihat:** foto produk sedikit membesar saat disentuh kursor, dan gambar baguette muncul di antara section saat digulir.

## 8. Responsif

- **Tablet 768 px dan seluler:** ikon menu pindah ke kanan, foto hero mengecil dan berpindah posisi.
- **768 px:** produk menjadi 2 kolom, galeri 2 foto, dan footer mulai menumpuk.

Bagian bawah halaman pada pratinjau seluler (320 px) tidak diperiksa sampai habis.

## 9. Adaptasi ke KantinHemat

| Wix | KantinHemat |
|---|---|
| Judul "Courante." | "KantinHemat" |
| Explore Menu | "Lihat Makanan" ke katalog |
| Cerita singkat | Penjelasan KantinHemat |
| Straight From Our Ovens | Makanan unggulan dari database, dengan harga asli dan harga diskon |
| Halaman Menu | Katalog per kategori, ditambah pencarian, filter, dan stok |
| Testimoni | Diganti cara pemesanan. Testimoni palsu tidak dibuat |
| Caught in the kitchen | Galeri foto makanan |
| Newsletter | Diganti ajakan daftar sebagai mahasiswa atau penjual |
| Visit Us | Pola untuk halaman detail toko, login, dan register |

**Yang tidak disalin:** foto, teks, logo, dan merek Courante. KantinHemat memakai foto dan nama sendiri.

**Yang perlu diperbaiki dari referensi:** teks putih header sulit dibaca saat melewati panel merah muda. Di KantinHemat warnanya akan berubah mengikuti latar.

## 10. Bentuk hero

Hero Wix memakai beberapa foto makanan tanpa latar. Pemilik proyek memilih satu foto 16:9, jadi foto itu ditampilkan utuh di layar lebar, dengan judul besar menimpa tepi atasnya dan tombol miring di tepi bawah. Gaya makanan "melayang" dari Wix dipakai di section berikutnya, dengan dua mangkuk yang dipotong dari foto hero.
