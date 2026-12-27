<?php

namespace App\Services;

use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use App\Models\Makanan;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya tempat yang mengubah stok karena pesanan.
 */
class LayananPesanan
{
    public function buat(User $pembeli, int $makananId, int $jumlah, string $token, MetodeBayar $metode = MetodeBayar::Tunai): Pesanan
    {
        return DB::transaction(function () use ($pembeli, $makananId, $jumlah, $token, $metode) {
            // Baris makanan dikunci, jadi dua pembeli tidak memakai stok yang sama.
            // Diawali perintah tulis supaya SQLite ikut mengantre, bukan gagal karena terkunci.
            Makanan::whereKey($makananId)->touch();
            $makanan = Makanan::whereHas('toko')->lockForUpdate()->findOrFail($makananId);

            // Form yang sama terkirim lagi: kembalikan pesanan yang sudah ada.
            if ($lama = Pesanan::where('token', $token)->first()) {
                abort_unless($lama->user_id === $pembeli->id, 409);

                return $lama;
            }

            if ($makanan->lewatBatasAmbil()) {
                throw ValidationException::withMessages(['jumlah' => 'Batas jam pengambilan makanan ini sudah lewat.']);
            }

            // Pengurangan bersyarat ini menjamin stok tidak pernah negatif.
            $berkurang = Makanan::whereKey($makanan->id)->where('stok', '>=', $jumlah)->decrement('stok', $jumlah);

            if ($berkurang === 0) {
                throw ValidationException::withMessages([
                    'jumlah' => $makanan->stok > 0 ? "Stok tidak cukup. Sisa {$makanan->stok} porsi." : 'Stok makanan ini sudah habis.',
                ]);
            }

            return Pesanan::create([
                'token' => $token,
                'user_id' => $pembeli->id,
                'makanan_id' => $makanan->id,
                'jumlah' => $jumlah,
                'harga_satuan' => $makanan->harga_diskon,
                'total_harga' => $makanan->harga_diskon * $jumlah,
                'status' => StatusPesanan::Menunggu,
                'metode_bayar' => $metode,
            ]);
        }, 3);
    }

    public function ubahStatus(Pesanan $pesanan, StatusPesanan $tujuan, string $peran, ?MetodeBayar $metode = null, ?float $uang = null): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $tujuan, $peran, $metode, $uang) {
            Pesanan::whereKey($pesanan->id)->touch();
            $pesanan = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
            $asal = $pesanan->status;

            if (! in_array($tujuan, $asal->tujuan($peran), true)) {
                throw ValidationException::withMessages([
                    'status' => "Pesanan berstatus {$asal->label()} tidak bisa diubah menjadi {$tujuan->label()}.",
                ]);
            }

            $bayar = $tujuan === StatusPesanan::Selesai ? $this->pembayaran($pesanan, $metode, $uang) : [];

            // Hanya berhasil bila status belum diubah permintaan lain, jadi stok kembali tepat satu kali.
            $berubah = Pesanan::whereKey($pesanan->id)->where('status', $asal)->update([
                'status' => $tujuan,
                'waktu_ambil' => $tujuan === StatusPesanan::Selesai ? now() : null,
            ] + $bayar);

            if ($berubah === 1 && $tujuan === StatusPesanan::Dibatalkan) {
                Makanan::withTrashed()->whereKey($pesanan->makanan_id)->increment('stok', $pesanan->jumlah);
            }

            return $pesanan->refresh();
        }, 3);
    }

    // Pesanan hanya bisa selesai bila pembayarannya dicatat, termasuk yang tunai.
    private function pembayaran(Pesanan $pesanan, ?MetodeBayar $metode, ?float $uang): array
    {
        if (! $metode) {
            throw ValidationException::withMessages(['metode_bayar' => 'Pilih metode pembayaran dulu.']);
        }

        if ($metode === MetodeBayar::Tunai && ($uang === null || $uang < (float) $pesanan->total_harga)) {
            throw ValidationException::withMessages(['uang_diterima' => 'Uang yang diterima kurang dari total pesanan.']);
        }

        return [
            'metode_bayar' => $metode,
            'uang_diterima' => $metode === MetodeBayar::Tunai ? $uang : null,
            'dibayar_pada' => now(),
        ];
    }
}
