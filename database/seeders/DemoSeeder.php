<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Makanan;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk uji coba dan presentasi.
 * Nama toko, harga, dan stok adalah contoh, bukan data asli.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'mahasiswa@kantinhemat.test'],
            ['name' => 'Mahasiswa Contoh', 'password' => 'password123', 'role' => 'mahasiswa'],
        );

        // Akun tim untuk menambah mitra toko. Peran admin tidak bisa dipilih di halaman daftar.
        User::firstOrCreate(
            ['email' => 'admin@kantinhemat.test'],
            ['name' => 'Admin KantinHemat', 'password' => 'password123', 'role' => 'admin'],
        );

        $kategori = Kategori::pluck('id', 'nama_kategori');

        foreach ($this->tokos() as $i => $data) {
            $penjual = User::firstOrCreate(
                ['email' => 'penjual'.($i + 1).'@kantinhemat.test'],
                ['name' => 'Penjual Contoh '.($i + 1), 'password' => 'password123', 'role' => 'penjual'],
            );

            $toko = $penjual->toko()->withTrashed()->first()
                ?? $penjual->toko()->create($data['toko']);

            foreach ($data['makanans'] as [$nama, $foto, $kat, $asli, $diskon, $stok, $batas, $deskripsi]) {
                Makanan::withTrashed()->firstOrCreate(
                    ['toko_id' => $toko->id, 'nama_makanan' => $nama],
                    [
                        'kategori_id' => $kategori[$kat],
                        'deskripsi' => $deskripsi,
                        'harga_asli' => $asli,
                        'harga_diskon' => $diskon,
                        'stok' => $stok,
                        'batas_jam_ambil' => $batas,
                        'foto' => "images/foods/{$foto}.webp",
                    ],
                );
            }
        }
    }

    private function tokos(): array
    {
        return [
            [
                'toko' => ['nama_toko' => 'Dapur Nusantara', 'alamat' => 'Kantin kampus, kios 1', 'kontak' => '0812 0000 0001', 'jam_buka' => '08.00-22.00', 'foto' => 'images/foods/nasi-ayam-bakar.webp'],
                'makanans' => [
                    ['Nasi Ayam Bakar', 'nasi-ayam-bakar', 'Makanan Berat', 22000, 14000, 8, '21:30', 'Nasi putih, ayam bakar bumbu kecap, sambal, selada, dan timun.'],
                    ['Nasi Ayam Kremes', 'nasi-ayam-kremes', 'Makanan Berat', 21000, 13000, 6, '21:30', 'Ayam goreng dengan kremes, tahu goreng, lalapan, dan sambal.'],
                    ['Nasi Ayam Telur Asin', 'nasi-ayam-telur-asin', 'Makanan Berat', 23000, 15000, 4, '21:00', 'Ayam goreng saus telur asin, nasi, dan tumis sayur.'],
                    ['Nasi Ayam Serundeng', 'nasi-ayam-serundeng', 'Makanan Berat', 20000, 12000, 5, '21:00', 'Ayam goreng bertabur serundeng, sambal, dan timun.'],
                ],
            ],
            [
                'toko' => ['nama_toko' => 'Kuah Hangat', 'alamat' => 'Kantin kampus, kios 4', 'kontak' => '0812 0000 0002', 'jam_buka' => '09.00-22.00', 'foto' => 'images/foods/soto-ayam.webp'],
                'makanans' => [
                    ['Soto Ayam', 'soto-ayam', 'Makanan Berat', 17000, 11000, 9, '21:30', 'Kuah kuning, suwiran ayam, tauge, telur, dan jeruk nipis.'],
                    ['Bakso Kuah', 'bakso', 'Makanan Berat', 18000, 12000, 7, '21:30', 'Bakso sapi dengan kuah kaldu dan pangsit goreng.'],
                    ['Dimsum Siomay', 'dimsum', 'Makanan Ringan', 16000, 10000, 8, '20:30', 'Siomay kukus dengan taburan wortel.'],
                    ['Mie Ayam', 'mie-ayam', 'Makanan Berat', 15000, 10000, 11, '21:00', 'Mie dengan potongan ayam kecap dan daun bawang.'],
                ],
            ],
            [
                'toko' => ['nama_toko' => 'Camilan Sore', 'alamat' => 'Kantin kampus, kios 7', 'kontak' => '0812 0000 0003', 'jam_buka' => '10.00-22.00', 'foto' => 'images/foods/takoyaki.webp'],
                'makanans' => [
                    ['Takoyaki', 'takoyaki', 'Makanan Ringan', 15000, 9000, 10, '21:30', 'Bola takoyaki dengan saus, mayones, dan nori.'],
                    ['Risoles Mayo', 'risoles-mayo', 'Makanan Ringan', 12000, 7000, 15, '21:30', 'Risoles isi telur, daging asap, dan mayones.'],
                    ['Pisang Cokelat Keju', 'pisang-cokelat-keju', 'Makanan Ringan', 14000, 8000, 9, '21:00', 'Pisang goreng dengan cokelat dan keju parut.'],
                    ['Dorayaki', 'dorayaki', 'Roti dan Kue', 10000, 6000, 12, '20:30', 'Kue dadar lembut dengan isian manis.'],
                ],
            ],
            [
                'toko' => ['nama_toko' => 'Lauk Rumahan', 'alamat' => 'Kantin kampus, kios 9', 'kontak' => '0812 0000 0004', 'jam_buka' => '08.00-22.00', 'foto' => 'images/foods/telur-balado.webp'],
                'makanans' => [
                    ['Nasi Bakar', 'nasi-bakar', 'Makanan Berat', 16000, 9000, 10, '21:00', 'Nasi berbumbu dibungkus daun pisang lalu dibakar.'],
                    ['Tempe Orek Cabai', 'tempe-orek', 'Makanan Berat', 10000, 6000, 12, '20:30', 'Tempe tumis manis pedas dengan cabai hijau dan merah.'],
                    ['Telur Balado', 'telur-balado', 'Makanan Berat', 9000, 5000, 14, '20:30', 'Telur rebus dengan bumbu balado merah.'],
                    ['Rice Bowl Sambal Matah', 'rice-bowl', 'Makanan Berat', 20000, 13000, 0, '21:00', 'Nasi, telur, dan sambal matah dengan bawang merah segar.'],
                ],
            ],
        ];
    }
}
