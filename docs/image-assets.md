# Inventaris Aset Foto

Sumber: `Foto_untuk_web.pdf`, 14 halaman, dibuat dari Microsoft Word.

## 1. Temuan utama

1. **PDF berisi 20 foto makanan** untuk katalog dan galeri. Jumlah ini sudah dikonfirmasi pemilik proyek. Tidak ada foto duplikat dan tidak ada foto yang hilang.
2. **Foto hero diberikan terpisah** oleh pemilik proyek dan tidak diambil dari PDF (lihat bagian 6).
3. Semua foto adalah JPEG yang tertanam, bukan hasil scan halaman, dan sudah diekstrak tanpa kompresi ulang. Word kemungkinan sudah mengompresi foto saat menyimpan (kualitas JPEG sekitar 75). **File foto asli akan memberi hasil lebih baik daripada PDF ini.**
4. Hanya foto 19 yang resolusinya sudah di atas target katalog 1200 x 900. Tidak ada foto yang mencapai 1920 x 1080.
5. Empat foto memuat watermark, tulisan, atau merek pihak lain (lihat bagian 4).

## 2. Daftar foto

Nama makanan adalah perkiraan dari tampilan foto. Mohon dikoreksi bila keliru. Foto asli ada di `public/images/original/`, versi katalog 1200 x 900 di `foods/`, dan versi galeri setinggi 640 px di `gallery/`.

| No | Nama (perkiraan) | File sumber | Hal. PDF | Resolusi asli | Rasio | Kondisi | Usulan penggunaan | Catatan | Metode, resolusi hasil, dan status |
|---|---|---|---|---|---|---|---|---|---|
| 01 | Chicken katsu saus | `img-000.jpg` | 1 | 1200 x 630 | 1.90:1 | Baik | Katalog | Ada tulisan akun @dapur_illy | AI x4plus, 4800 x 2520. **Ditahan**, belum dipasang |
| 02 | Bakso kuah | `img-001.jpg` | 1 | 1000 x 641 | 1.56:1 | Cukup | Katalog | - | AI x4plus, 4000 x 2564. Dipakai |
| 03 | Dorayaki | `img-002.jpg` | 2 | 640 x 640 | 1.00:1 | Kurang tajam, ada bintik kompresi | Katalog | - | AI x4plus, 2560 x 2560. Dipakai |
| 04 | Dimsum siomay | `img-003.jpg` | 3 | 735 x 490 | 1.50:1 | Cukup | Katalog | - | AI x4plus, 2940 x 1960. Dipakai |
| 05 | Jamur crispy | `img-004.jpg` | 3 | 751 x 532 | 1.41:1 | Kurang tajam | Katalog atau galeri | Ada tulisan terpotong di tepi atas | AI x4plus, 3004 x 2128. **Ditahan**, belum dipasang |
| 06 | Mie ayam | `img-005.jpg` | 4 | 700 x 465 | 1.51:1 | Cukup | Katalog | - | AI x4plus, 2800 x 1860. Dipakai |
| 07 | Nasi ayam bakar | `img-006.jpg` | 5 | 760 x 760 | 1.00:1 | Baik | Katalog | - | AI x4plus, 3040 x 3040. Dipakai |
| 08 | Nasi ayam sambal matah | `img-007.jpg` | 6 | 1253 x 836 | 1.50:1 | Baik | Galeri | **Watermark "Magnific" berulang di seluruh foto** | AI x4plus, 5012 x 3344. **Ditahan**, belum dipasang |
| 09 | Nasi ayam kremes | `img-008.jpg` | 6 | 800 x 500 | 1.60:1 | Baik | Katalog | - | AI 70%, foto asli 30%, 3200 x 2000. Dipakai |
| 10 | Nasi ayam serundeng | `img-009.jpg` | 7 | 500 x 500 | 1.00:1 | Resolusi rendah | Katalog | - | AI 60%, foto asli 40%, 2000 x 2000. Dipakai |
| 11 | Nasi ayam saus telur asin | `img-010.jpg` | 8 | 760 x 760 | 1.00:1 | Baik | Katalog | - | AI x4plus, 3040 x 3040. Dipakai |
| 12 | Nasi bakar | `img-011.jpg` | 9 | 1200 x 800 | 1.50:1 | Baik | Katalog | - | AI x4plus, 4800 x 3200. Dipakai |
| 13 | Onigiri kemasan | `img-012.jpg` | 10 | 840 x 840 | 1.00:1 | Cukup | Katalog | Kemasan merek REWE (Jerman) | AI x4plus, 3360 x 3360. **Ditahan**, belum dipasang |
| 14 | Tempe orek cabai | `img-013.jpg` | 11 | 630 x 380 | 1.66:1 | Resolusi rendah | Katalog | - | AI x4plus, 2520 x 1520. Dipakai |
| 15 | Pisang cokelat keju | `img-014.jpg` | 11 | 1000 x 573 | 1.75:1 | Baik | Katalog atau galeri | - | AI x4plus, 4000 x 2292. Dipakai |
| 16 | Rice bowl sambal matah | `img-015.jpg` | 12 | 440 x 440 | 1.00:1 | Resolusi terendah, kurang tajam | Katalog | - | AI x4plus, 1760 x 1760. Dipakai |
| 17 | Risoles mayo | `img-016.jpg` | 12 | 1280 x 720 | 1.78:1 | Cukup | Katalog | - | AI x4plus, 5120 x 2880. Dipakai |
| 18 | Soto ayam | `img-017.jpg` | 13 | 617 x 411 | 1.50:1 | Resolusi rendah | Katalog | - | AI x4plus, 2468 x 1644. Dipakai |
| 19 | Takoyaki | `img-018.jpg` | 13 | 1600 x 1171 | 1.37:1 | Cukup, kompresi terlihat | Katalog | - | AI x4plus, 6400 x 4684. Dipakai |
| 20 | Telur balado | `img-019.jpg` | 14 | 768 x 960 | 0.80:1 | Cukup, kompresi terlihat | Katalog | - | AI x4plus, 3072 x 3840. Dipakai |

## 3. Risiko pemotongan (crop)

| Foto | Bentuk asli | Bagian yang hilang bila dipotong ke 4:3 |
|---|---|---|
| 03, 07, 10, 11, 13, 16 | Persegi | 25% |
| 17 | 16:9 | 25% |
| 01 | Melebar | 30% |
| 20 | Tegak | **40%** |
| Lainnya | - | 2-24% |

Pada foto yang makanannya memenuhi bingkai (03, 10, 16, 20), crop 4:3 berisiko memotong objek utama. Saran: simpan hasil upscaling dalam rasio asli, lalu buat versi 4:3 hanya untuk foto yang aman. Untuk yang lain, kartu katalog memakai bingkai persegi, yang juga lebih dekat ke desain Wix.

## 4. Foto dengan tanda pihak lain

| Foto | Tanda | Saran |
|---|---|---|
| 08 | Watermark "Magnific" berulang | Ganti dengan versi berlisensi atau foto sendiri |
| 01 | Tulisan @dapur_illy | Minta izin pemilik atau ganti |
| 05 | Tulisan nama yang terpotong | Pastikan sumbernya |
| 13 | Kemasan merek REWE | Pastikan memang produk yang dijual, atau ganti |

Watermark tidak akan saya hapus. Upscaling juga akan membuat tanda ini makin jelas.

## 5. Uji alat AI upscaling

| Alat | Status |
|---|---|
| Real-ESRGAN `RealESRGAN_x4plus` | **Bisa dijalankan** (CPU, lewat PyTorch) |
| Real-ESRGAN `realesr-general-x4v3` | **Bisa dijalankan** (CPU, lewat PyTorch) |
| Upscayl, chaiNNer | Tidak dicoba karena berupa aplikasi desktop |
| GPU | Tidak tersedia, tidak diperlukan untuk 20 foto |

Model `realesr-general-x4v3` membuat permukaan dorayaki terlalu halus, jadi yang dipakai adalah `RealESRGAN_x4plus`.

### Hasil uji pada 6 foto

| Foto | Resolusi awal | Resolusi hasil | Metode | Kemiripan dengan sumber (SSIM) | Penilaian pada tampilan 100% |
|---|---|---|---|---|---|
| 03 Dorayaki | 640 x 640 | 2560 x 2560 | x4plus | 0,943 | Baik. Pori kue tetap ada, bintik kompresi hilang |
| 10 Nasi ayam serundeng | 500 x 500 | 2000 x 2000 | x4plus 60% dicampur foto asli 40%, koreksi warna | 0,953 | **Terbatas.** Bentuk terjaga, tetapi sumbernya terlalu kecil |
| 14 Tempe orek | 630 x 380 | 2520 x 1520 | x4plus, koreksi warna | 0,935 | Baik. Tepi cabai dan tempe tegas |
| 16 Rice bowl | 440 x 440 | 1760 x 1760 | x4plus | 0,954 | Baik. Peningkatan paling terlihat |
| 18 Soto ayam | 617 x 411 | 2468 x 1644 | x4plus | 0,846 | Baik secara visual, tetapi paling banyak berubah dari sumber |
| 20 Telur balado | 768 x 960 | 3072 x 3840 | x4plus | 0,976 | Baik. Paling setia pada sumber |

SSIM dihitung dengan mengecilkan hasil ke ukuran asli lalu membandingkannya dengan foto sumber. Nilai 1 berarti identik. Noise yang hilang ikut menurunkan nilai ini, jadi angka lebih rendah tidak selalu berarti lebih buruk.

Pada percobaan pertama foto 10, AI penuh mengubah tekstur serundeng menjadi mirip daging. Hasil itu ditolak dan diganti versi konservatif.

**Batas yang perlu diketahui:** detail dari AI adalah perkiraan, bukan detail asli yang kembali.

### 14 foto lainnya

Diproses dengan model yang sama dan koreksi warna, lalu diperiksa pada tampilan 100%. Foto 09 dicampur 30% foto asli karena remah kremesnya menjadi terlalu halus. Foto 20 (telur balado) berbentuk tegak, jadi sisi kiri dan kanan versi katalognya diisi latar yang diburamkan supaya telurnya tidak terpotong.

## 6. Foto hero

Sumber: `foto-makanan-4k_1.webp`, dipilih pemilik proyek. Tidak ada file asli yang lebih baik.

| Pemeriksaan | Hasil |
|---|---|
| Ukuran file | 3840 x 2160 |
| Detail sebenarnya | Kira-kira setara foto selebar 960 px |
| Proses | Dikecilkan ke 960 px, AI x4plus, lalu 75% AI dicampur 25% foto asli |
| Hasil | `hero-1920.webp` (1920 x 1080) dan `hero-960.webp` untuk HP |
| Catatan | Tajam pada ukuran tampil. Bila diperbesar, sebagian daun dan udang tampak halus seperti lukisan |

`mangkuk-1.webp` dan `mangkuk-2.webp` adalah potongan dari foto hero yang sama.

## 7. Ringkasan

| Status | Jumlah |
|---|---|
| AI upscaling dan dipakai di website | 16 foto makanan dan 1 hero |
| AI upscaling tetapi ditahan | 4 (01, 05, 08, 13) |
| Hanya diperbaiki tanpa AI | 0 |
| Belum diproses | 0 |

Empat foto yang ditahan memuat watermark, tulisan, atau merek pihak lain. File-nya tidak dimasukkan ke repository karena repository ini publik.
