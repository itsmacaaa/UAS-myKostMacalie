<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\KategoriKamar;
use Illuminate\Http\Request;

class KamarControllerAdmin extends Controller
{
    public function index()
    {
        $kamar = Kamar::with('kategori')->orderBy('id', 'asc')->get();

        return view('admin.kamar.index', compact('kamar'));
    }

    public function create()
    {
        $kategori = KategoriKamar::orderBy('nama_kategori')->get();
        $kamar = new Kamar();

        return view('admin.kamar.create', compact('kategori', 'kamar'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Kamar::create($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

        private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_kamar_id' => 'required|exists:kategori_kamar,id',
            'nama_kamar'        => 'required|string|max:150',
            'harga_bulanan'     => 'required|integer|min:0',
            'stok'              => 'required|integer|min:0',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'exists'   => 'Kategori yang dipilih tidak valid.',
        ], [
            'kategori_kamar_id' => 'Kategori',
            'nama_kamar'        => 'Nama kamar',
            'harga_bulanan'     => 'Harga / bulan',
            'stok'              => 'Stok',
        ]);
    }

    public function show(Kamar $kamar)
    {
        $kamar->load('kategori');

        return view('admin.kamar.show', compact('kamar'));
    }
    public function edit(Kamar $kamar)
    {
        $kategori = KategoriKamar::orderBy('nama_kategori')->get();

        return view('admin.kamar.edit', compact('kamar', 'kategori'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $data = $this->validasi($request);

        $kamar->update($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        $kamar->delete();

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}