<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Toko extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nama_toko',
        'alamat',
        'kontak',
        'jam_buka',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function makanans()
    {
        return $this->hasMany(Makanan::class);
    }
}
