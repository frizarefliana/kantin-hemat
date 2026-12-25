<?php

namespace App\Services;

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
    public function buat(User $pembeli, int $makananId, int $jumlah, string $token): Pesanan
    {
        return DB::transaction(function () use ($pembeli, $makananId, $jumlah, $token) {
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
            ]);
        }, 3);
    }

    public function ubahStatus(Pesanan $pesanan, StatusPesanan $tujuan, string $peran): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $tujuan, $peran) {
            Pesanan::whereKey($pesanan->id)->touch();
            $pesanan = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
            $asal = $pesanan->status;

            if (! in_array($tujuan, $asal->tujuan($peran), true)) {
                throw ValidationException::withMessages([
                    'status' => "Pesanan berstatus {$asal->label()} tidak bisa diubah menjadi {$tujuan->label()}.",
                ]);
            }

            // Hanya berhasil bila status belum diubah permintaan lain, jadi stok kembali tepat satu kali.
            $berubah = Pesanan::whereKey($pesanan->id)->where('status', $asal)->update([
                'status' => $tujuan,
                'waktu_ambil' => $tujuan === StatusPesanan::Selesai ? now() : null,
            ]);

            if ($berubah === 1 && $tujuan === StatusPesanan::Dibatalkan) {
                Makanan::withTrashed()->whereKey($pesanan->makanan_id)->increment('stok', $pesanan->jumlah);
            }

            return $pesanan->refresh();
        }, 3);
    }
}
