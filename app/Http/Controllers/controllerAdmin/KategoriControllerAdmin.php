<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\KategoriKamar;
use Illuminate\Http\Request;

class KategoriControllerAdmin extends Controller
{
    public function index()
    {
        $kategori = KategoriKamar::withCount('kamar')->orderBy('id', 'asc')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        KategoriKamar::create($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Data kategori kamar berhasil ditambahkan.');
    }

    public function show(KategoriKamar $kategori)
    {
        $kategori->load('kamar');

        return view('admin.kategori.show', compact('kategori'));
    }

    public function edit(KategoriKamar $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriKamar $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Data kategori kamar berhasil diperbarui.');
    }

    public function destroy(KategoriKamar $kategori)
    {
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Data kategori kamar berhasil dihapus.');
    }
}