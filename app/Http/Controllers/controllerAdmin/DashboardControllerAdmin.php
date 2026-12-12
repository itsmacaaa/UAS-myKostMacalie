<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\KategoriKamar;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardControllerAdmin extends Controller
{
    public function index(Request $request)
    {
        $totalKategori = KategoriKamar::count();
        $totalKamar = Kamar::count();
        $kamarTersedia = Kamar::where('stok', '>', 0)->count();
        $pemesananMasuk = Pemesanan::count();
        $totalPemesanan = Pemesanan::count();
        $totalPembayaran = Pembayaran::count();
        $totalTransaksi = Pembayaran::sum('jumlah_bayar');
        $totalPengguna = User::count();

        $search = trim((string) $request->input('search'));

        $pemesananTerbaru = Pemesanan::orderBy('id', 'desc')->get();

        return view('admin.dashboard', compact(
            'totalKategori',
            'totalKamar',
            'kamarTersedia',
            'pemesananMasuk',
            'totalPemesanan',
            'totalPembayaran',
            'totalTransaksi',
            'totalPengguna',
            'pemesananTerbaru',
            'search'
        ));
    }
}