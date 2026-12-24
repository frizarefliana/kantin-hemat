<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Makanan extends Model
{
    use SoftDeletes;

    protected $table = 'makanans';

    protected $fillable = [
        'toko_id',
        'kategori_id',
        'nama_makanan',
        'deskripsi',
        'harga_asli',
        'harga_diskon',
        'stok',
        'batas_jam_ambil',
        'foto',
    ];

    protected $casts = [
        'harga_asli' => 'decimal:2',
        'harga_diskon' => 'decimal:2',
        'stok' => 'integer',
    ];

    // Foto unggahan ada di storage, foto bawaan proyek ada di public/images.
    public function getFotoUrlAttribute(): ?string
    {
        if (! $this->foto) {
            return null;
        }

        return asset(str_starts_with($this->foto, 'images/') ? $this->foto : 'storage/'.$this->foto);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

    // Potongan harga dalam persen, dibulatkan ke bawah supaya tidak melebihkan.
    public function getPersenDiskonAttribute(): int
    {
        return $this->harga_asli > 0
            ? (int) floor(($this->harga_asli - $this->harga_diskon) / $this->harga_asli * 100)
            : 0;
    }

    // Benar bila jam sekarang sudah melewati batas pengambilan hari ini.
    public function lewatBatasAmbil(): bool
    {
        return now()->format('H:i') > substr($this->batas_jam_ambil, 0, 5);
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
