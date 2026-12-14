<?php

namespace App\Http\Controllers\controllerUser; //alamat folder file

use App\Http\Controllers\Controller; // induk dari controller laravel
use App\Models\Kamar; // model untuk mengambil data kamar
use App\Models\KategoriKamar; // model untuk mengambil data kategori kamar
use Illuminate\Http\Request; // untuk mmelakukan request dari user

class KamarControllerUser extends Controller // class besar untuk melakukan semua tugas
{
    public function index(Request $request) // method utama untuk menampilkan data kamar + fitur pencarian
    {
        $cari = $request->input('cari'); // mengambil nilai ketika user mencari data

        $kamar = Kamar::with('kategori') // mengambil data kategori kamar
            ->when($cari, function ($query) use ($cari) { // hanya bisa mencari beberapa data saja
                $query->where('nama_kamar', 'like', '%' . $cari . '%') // mencari nama kamar 
                    ->orWhere('fasilitas', 'like', '%' . $cari . '%') // mencari fasilitas
                    ->orWhereHas('kategori', function ($kat) use ($cari) { // mencari nama kategori
                        $kat->where('nama_kategori', 'like', '%' . $cari . '%'); // mencari nama kategori 
                    });
            })
        ->latest() // urut data berdasarkan id dari kecil - besar
        ->get(); // eksekusi query hasilnya

        $kategori = KategoriKamar::latest()->get(); // mengambil dari id terkecil - terbesar 

        return view('user.kamar.index', compact('kamar', 'kategori')); // mengirimkan dan menampilkan data kamar dan kategori ke halaman blade
    }

    public function show($id) // menampilkan halaman detail untuk satu kamar berdasarkan id
    {
        $kamar = Kamar::with('kategori')->findOrFail($id); // mencari satu kamar sesuai id berdasarkan kategorinya

        return view('user.kamar.show', compact('kamar')); // mengirimkan dan menampilkan ke halaman blade
    }
}