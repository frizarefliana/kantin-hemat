# Dokumentasi API KantinHemat

API ini hanya untuk membaca katalog, tanpa login. Batas pemakaian 60 permintaan per menit untuk tiap alamat IP.

Alamat dasar di laptop: `http://localhost:8000/api`

## Bentuk jawaban

Berhasil:

```json
{ "success": true, "message": "Berhasil", "data": {}, "meta": {} }
```

`meta` hanya ada pada daftar yang berhalaman.

Gagal:

```json
{ "success": false, "message": "Data yang dikirim tidak valid.", "errors": { "per_page": ["Per page maksimal 50."] } }
```

`errors` hanya ada pada kode 422.

| Kode | Arti |
|---|---|
| 200 | Berhasil |
| 404 | Data atau alamat tidak ditemukan |
| 405 | Metode selain GET |
| 422 | Parameter tidak valid |
| 429 | Terlalu banyak permintaan |

## GET /makanan

Daftar makanan dari toko yang aktif.

| Parameter | Wajib | Keterangan |
|---|---|---|
| `q` | Tidak | Cari di nama makanan, maksimal 100 karakter |
| `kategori_id` | Tidak | Harus kategori yang ada |
| `tersedia` | Tidak | `1` untuk makanan yang stoknya masih ada |
| `per_page` | Tidak | 1 sampai 50, bawaan 12 |
| `page` | Tidak | Nomor halaman |

```bash
curl "http://localhost:8000/api/makanan?q=soto&tersedia=1"
```

```json
{
  "success": true,
  "message": "Berhasil",
  "data": [
    {
      "id": 7,
      "nama": "Soto Ayam",
      "deskripsi": "Kuah kuning, suwiran ayam, tauge, telur, dan jeruk nipis.",
      "harga_asli": 17000,
      "harga_diskon": 11000,
      "stok": 9,
      "tersedia": true,
      "batas_jam_ambil": "21:30",
      "foto": "http://localhost:8000/images/foods/soto-ayam.webp",
      "kategori": { "id": 1, "nama": "Makanan Berat" },
      "toko": { "id": 2, "nama": "Kuah Hangat", "alamat": "Kantin kampus, kios 4" }
    }
  ],
  "meta": { "halaman": 1, "halaman_terakhir": 1, "per_halaman": 12, "total": 1 }
}
```

## GET /makanan/{id}

Satu makanan dengan bentuk yang sama seperti di atas.

## GET /makanan/{id}/stok

```json
{ "success": true, "message": "Berhasil", "data": { "id": 7, "stok": 9, "bisa_dipesan": true } }
```

`bisa_dipesan` bernilai `false` bila stok habis atau batas jam pengambilan hari itu sudah lewat.

## GET /kategori

```json
{ "success": true, "message": "Berhasil", "data": [ { "id": 5, "nama": "Lainnya" } ] }
```
