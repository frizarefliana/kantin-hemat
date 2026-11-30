# Rencana Modul: CRUD Makanan Sisa

**Penanggung jawab:** Elsa Yulianti (L200240271)

## Entitas
Makanan: id, toko_id, kategori_id, nama_makanan, deskripsi, harga_asli,
harga_diskon, stok, batas_jam_ambil, foto
Kategori: id, nama_kategori

## Rencana CRUD
- Create: penjual menambah makanan sisa
- Read: katalog makanan, detail makanan, pencarian dan filter
- Update: ubah harga, stok, dan batas jam ambil
- Delete: hapus makanan

## Relasi
Makanan milik satu toko dan satu kategori. Satu makanan bisa memiliki banyak pesanan.