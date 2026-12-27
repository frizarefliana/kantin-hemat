<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MakananResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama_makanan,
            'deskripsi' => $this->deskripsi,
            'harga_asli' => (float) $this->harga_asli,
            'harga_diskon' => (float) $this->harga_diskon,
            'stok' => $this->stok,
            'tersedia' => $this->stok > 0,
            'batas_jam_ambil' => substr($this->batas_jam_ambil, 0, 5),
            'foto' => $this->foto_url,
            'kategori' => ['id' => $this->kategori->id, 'nama' => $this->kategori->nama_kategori],
            'toko' => ['id' => $this->toko->id, 'nama' => $this->toko->nama_toko, 'alamat' => $this->toko->alamat],
        ];
    }
}
