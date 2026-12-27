<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * CRUD mitra toko untuk admin (tim KantinHemat).
 * Setiap toko punya satu akun penjual, jadi keduanya dibuat bersamaan.
 */
class MitraController extends Controller
{
    public function index()
    {
        $tokos = Toko::withTrashed()->with('user')->withCount('makanans')
            ->orderByRaw('deleted_at is not null')
            ->orderBy('nama_toko')
            ->paginate(20);

        return view('mitra.index', compact('tokos'));
    }

    public function create()
    {
        return view('mitra.form', ['toko' => new Toko]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request) + $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'password' => ['required', Password::min(8)],
        ]);
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('toko', 'public');
        }

        DB::transaction(function () use ($data) {
            $penjual = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'penjual',
            ]);
            $penjual->toko()->create($data);
        });

        return redirect()->route('mitra.index')->with('ok', 'Mitra toko ditambahkan.');
    }

    public function edit(Toko $toko)
    {
        return view('mitra.form', compact('toko'));
    }

    public function update(Request $request, Toko $toko)
    {
        $data = $this->validasi($request);
        unset($data['foto']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('toko', 'public');
        }

        $toko->update($data);

        return redirect()->route('mitra.index')->with('ok', 'Data toko disimpan.');
    }

    public function destroy(Toko $toko)
    {
        if (Pesanan::untukToko($toko)->aktif()->exists()) {
            return back()->with('error', 'Toko masih punya pesanan yang belum selesai.');
        }

        $toko->delete();

        return back()->with('ok', 'Toko dinonaktifkan.');
    }

    public function pulihkan(int $id)
    {
        Toko::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('ok', 'Toko aktif lagi.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_toko' => ['required', 'string', 'max:100', Rule::unique('tokos')->ignore($request->route('toko'))],
            'alamat' => 'required|string|max:255',
            'kontak' => ['required', 'regex:/^[0-9+ -]{8,20}$/'],
            'jam_buka' => 'required|string|max:50',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
