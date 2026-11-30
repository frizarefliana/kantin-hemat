# Rencana Modul: CRUD Pesanan

**Penanggung jawab:** Asmara Mawaddah (L200240274)

## Entitas
Pesanan: id, user_id, makanan_id, jumlah, total_harga,
status (menunggu / siap diambil / selesai / dibatalkan), waktu_ambil

## Rencana CRUD
- Create: mahasiswa membuat pesanan
- Read: riwayat pesanan mahasiswa dan daftar pesanan masuk untuk penjual
- Update: penjual mengubah status pesanan, mahasiswa bisa membatalkan
- Delete: hapus pesanan

## Relasi
Pesanan dibuat oleh satu user (mahasiswa) untuk satu makanan.
Stok makanan berkurang otomatis saat pesanan dibuat.