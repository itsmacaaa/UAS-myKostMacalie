<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\KategoriKamar;
use Illuminate\Http\Request;

class KamarControllerAdmin extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $kamar = Kamar::with('kategori')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_kamar', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('kategori', function ($kategoriQuery) use ($search) {
                            $kategoriQuery->where('nama_kategori', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->get();

        return view('admin.kamar.index', compact('kamar', 'search'));
    }

    public function create()
    {
        $kategori = KategoriKamar::latest('nama_kategori')->get();
        $kamar = new Kamar();

        return view('admin.kamar.create', compact('kategori', 'kamar'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $namaFile = time() . '_' . $request->file('foto')->getClientOriginalName();
            $request->file('foto')->move(public_path('assetsAdmin/images'), $namaFile);
            $data['foto'] = $namaFile;
        }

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
            'foto'              => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'exists'   => 'Kategori yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => ':attribute harus berformat jpg, jpeg, atau png.',
            'max'      => 'Ukuran :attribute maksimal 2 MB.',
        ], [
            'kategori_kamar_id' => 'Kategori',
            'nama_kamar'        => 'Nama kamar',
            'harga_bulanan'     => 'Harga / bulan',
            'stok'              => 'Stok',
            'foto'              => 'Foto kamar',
        ]);
    }

    public function show(Kamar $kamar)
    {
        $kamar->load('kategori');

        return view('admin.kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        $kategori = KategoriKamar::latest('nama_kategori')->get();

        return view('admin.kamar.edit', compact('kamar', 'kategori'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $pathLama = public_path('assetsAdmin/images/' . $kamar->foto);
            if ($kamar->foto && file_exists($pathLama)) {
                @unlink($pathLama);
            }

            $file = $request->file('foto');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assetsAdmin/images'), $namaFile);
            $data['foto'] = $namaFile;
        } else {
            unset($data['foto']);
        }

        $kamar->update($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        $pathLama = public_path('assetsAdmin/img/' . $kamar->foto);
        if ($kamar->foto && file_exists($pathLama)) {
            @unlink($pathLama);
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}