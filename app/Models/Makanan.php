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

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
