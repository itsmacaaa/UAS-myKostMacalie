<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\KategoriKamar;

class KamarControllerUser extends Controller
{
    public function index()
    {
        $kamar = Kamar::with('kategori')->orderBy('id', 'asc')->get();
        $kategori = KategoriKamar::orderBy('id', 'asc')->get();

        return view('user.kamar.index', compact('kamar', 'kategori'));
    }

    public function show($id)
    {
        $kamar = Kamar::with('kategori')->findOrFail($id);

        return view('user.kamar.show', compact('kamar'));
    }
}