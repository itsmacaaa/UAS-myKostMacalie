<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\KategoriKamar;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Models\User;

class DashboardControllerAdmin extends Controller
{
    public function index()
    {
        $totalKategori = KategoriKamar::count();
        $totalKamar = Kamar::count();
        $totalPengguna = User::count();
        $totalPemesanan = Pemesanan::count();
        $totalTransaksi = Pembayaran::count();
        $totalCheckIn = Pemesanan::where('status', 'check_in')->count();
        $totalCheckOut = Pemesanan::where('status', 'selesai')->count();

        $pemesananTerbaru = Pemesanan::with(['user', 'kamar'])
            ->orderBy('id', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalKategori',
            'totalKamar',
            'totalPengguna',
            'totalPemesanan',
            'totalTransaksi',
            'totalCheckIn',
            'totalCheckOut',
            'pemesananTerbaru'
        ));
    }
}