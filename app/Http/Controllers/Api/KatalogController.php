<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MakananResource;
use App\Models\Kategori;
use App\Models\Makanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// API baca untuk katalog. Bentuk jawaban selalu: success, message, data, dan meta bila ada halaman.
class KatalogController extends Controller
{
    public function makanan(Request $request): JsonResponse
    {
        $filter = $request->validate([
            'q' => 'nullable|string|max:100',
            'kategori_id' => 'nullable|integer|exists:kategoris,id',
            'tersedia' => 'nullable|boolean',
            'per_page' => 'nullable|integer|min:1|max:50',
        ]);

        $halaman = Makanan::with(['toko', 'kategori'])
            ->whereHas('toko')
            ->when($filter['q'] ?? null, fn ($query, $q) => $query->where('nama_makanan', 'like', "%{$q}%"))
            ->when($filter['kategori_id'] ?? null, fn ($query, $id) => $query->where('kategori_id', $id))
            ->when($request->boolean('tersedia'), fn ($query) => $query->where('stok', '>', 0))
            ->orderBy('id')
            ->paginate((int) ($filter['per_page'] ?? 12));

        return $this->jawab(MakananResource::collection($halaman->items()), meta: [
            'halaman' => $halaman->currentPage(),
            'halaman_terakhir' => $halaman->lastPage(),
            'per_halaman' => $halaman->perPage(),
            'total' => $halaman->total(),
        ]);
    }

    public function detail(int $id): JsonResponse
    {
        return $this->jawab(new MakananResource(
            Makanan::with(['toko', 'kategori'])->whereHas('toko')->findOrFail($id)
        ));
    }

    public function stok(int $id): JsonResponse
    {
        $makanan = Makanan::whereHas('toko')->findOrFail($id);

        return $this->jawab([
            'id' => $makanan->id,
            'stok' => $makanan->stok,
            'bisa_dipesan' => $makanan->stok > 0 && ! $makanan->lewatBatasAmbil(),
        ]);
    }

    public function kategori(): JsonResponse
    {
        return $this->jawab(Kategori::orderBy('nama_kategori')->get()->map(fn ($kategori) => [
            'id' => $kategori->id,
            'nama' => $kategori->nama_kategori,
        ]));
    }

    private function jawab(mixed $data, ?array $meta = null): JsonResponse
    {
        return response()->json(array_filter([
            'success' => true,
            'message' => 'Berhasil',
            'data' => $data,
            'meta' => $meta,
        ], fn ($nilai) => $nilai !== null));
    }
}
