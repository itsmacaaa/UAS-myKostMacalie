<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\KategoriKamar;
use Illuminate\Http\Request;

class KamarControllerUser extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->input('cari');

        $kamar = Kamar::with('kategori')
            ->when($cari, function ($query) use ($cari) {
                $query->where('nama_kamar', 'like', '%' . $cari . '%')
                    ->orWhere('fasilitas', 'like', '%' . $cari . '%')
                    ->orWhereHas('kategori', function ($kat) use ($cari) {
                        $kat->where('nama_kategori', 'like', '%' . $cari . '%');
                    });
            })
            ->orderBy('id', 'asc')
            ->get();

        $kategori = KategoriKamar::orderBy('id', 'asc')->get();

        return view('user.kamar.index', compact('kamar', 'kategori'));
    }

    public function show($id)
    {
        $kamar = Kamar::with('kategori')->findOrFail($id);

        return view('user.kamar.show', compact('kamar'));
    }
}