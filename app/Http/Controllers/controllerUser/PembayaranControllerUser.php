<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PembayaranControllerUser extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::all();

        return view('user.pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $pemesanan = Pemesanan::all();

        return view('user.pembayaran.index', compact('pemesanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pemesanan_id' => 'required',
            'metode_pembayaran' => 'required',
            'jumlah_bayar' => 'required',
        ]);

        $pembayaran = Pembayaran::create([
            'pemesanan_id' => $request->pemesanan_id,
            'kode_transaksi' => 'TRX-' . rand(1000, 9999),
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah_bayar' => $request->jumlah_bayar,
            'status_pembayaran' => 'menunggu_verifikasi',
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('user.pembayaran.detail', $pembayaran->id)
            ->with('success', 'Pembayaran berhasil dikirim.');
    }

    public function riwayat()
    {
        $pembayaran = Pembayaran::all();

        return view('user.pembayaran.riwayat', compact('pembayaran'));
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        return view('user.pembayaran.show', compact('pembayaran'));
    }
}