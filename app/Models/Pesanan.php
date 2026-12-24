<?php

namespace App\Models;

use App\Enums\MetodeBayar;
use App\Enums\StatusPesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $fillable = [
        'token',
        'user_id',
        'makanan_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'status',
        'waktu_ambil',
        'metode_bayar',
        'uang_diterima',
        'dibayar_pada',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'status' => StatusPesanan::class,
        'waktu_ambil' => 'datetime',
        'metode_bayar' => MetodeBayar::class,
        'uang_diterima' => 'decimal:2',
        'dibayar_pada' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Riwayat tetap terbaca walaupun makanannya sudah dihapus penjual.
    public function makanan()
    {
        return $this->belongsTo(Makanan::class)->withTrashed();
    }

    public function scopeAktif(Builder $query): void
    {
        $query->whereIn('status', [StatusPesanan::Menunggu, StatusPesanan::SiapDiambil]);
    }

    public function scopeUntukToko(Builder $query, Toko $toko): void
    {
        $query->whereHas('makanan', fn ($makanan) => $makanan->where('toko_id', $toko->id));
    }

    public function getKembalianAttribute(): float
    {
        return max(0, (float) $this->uang_diterima - (float) $this->total_harga);
    }

    public function getNomorAttribute(): string
    {
        return 'KH-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}
