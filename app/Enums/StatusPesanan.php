<?php

namespace App\Enums;

enum StatusPesanan: string
{
    case Menunggu = 'menunggu';
    case SiapDiambil = 'siap_diambil';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu',
            self::SiapDiambil => 'Siap diambil',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    // Pesanan aktif masih memegang stok dan belum diserahkan.
    public function aktif(): bool
    {
        return in_array($this, [self::Menunggu, self::SiapDiambil], true);
    }

    /** @return list<self> Status berikutnya yang boleh dipilih menurut peran pengguna. */
    public function tujuan(string $peran): array
    {
        return match (true) {
            $peran === 'penjual' && $this === self::Menunggu => [self::SiapDiambil, self::Dibatalkan],
            $peran === 'penjual' && $this === self::SiapDiambil => [self::Selesai, self::Dibatalkan],
            $peran === 'mahasiswa' && $this === self::Menunggu => [self::Dibatalkan],
            default => [],
        };
    }
}
