<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\KategoriKamar;
use Illuminate\Http\Request;

class KategoriControllerAdmin extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $kategori = KategoriKamar::withCount('kamar')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_kategori', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.kategori.index', compact('kategori', 'search'));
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
            'status' => 'required|in:aktif,nonaktif'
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
            'status' => 'required|in:aktif,nonaktif'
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