<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiControllerUser extends Controller
{
    public function create(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
        ;}

        $kamar = Kamar::all();
        $selectedKamarId = $request->query('kamar_id');

        return view('user.reservasi.create', compact('kamar', 'selectedKamarId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kamar_id'           => 'required',
            'tanggal_mulai'      => 'required',
            'durasi_bulan'       => 'required',
            'no_telepon'         => 'required',
            'tanggal_lahir'      => 'required',
            'pekerjaan_instansi' => 'required',
            'alamat'             => 'required',
        ]);

        $kamar = Kamar::findOrFail($request->kamar_id);

        if ($kamar->stok <= 0) {
            return redirect()->back()
        ;}

        $totalHarga = $kamar->harga_bulanan * $request->durasi_bulan;

        $reservasi = Pemesanan::create([
            'user_id'          => Auth::id(),
            'kamar_id'         => $kamar->id,
            'kode_booking'     => 'BK-' . rand(1000, 9999),
            'tanggal_mulai'    => $request->tanggal_mulai,
            'durasi_bulan'     => $request->durasi_bulan,
            'tanggal_selesai'  => $request->tanggal_mulai,
            'total_harga'      => $totalHarga,
            'status'           => 'menunggu_pembayaran',
            'catatan'          => $request->catatan,
        ]);

        $kamar->update([
            'status' => 'penuh',
            'stok'   => 0,
        ]);

        return redirect()->route('user.reservasi.detail', $reservasi->id)
            ->with('success', 'Reservasi berhasil dibuat.');
    }

    public function show($id)
    {
        $reservasi = Pemesanan::findOrFail($id);

        return view('user.reservasi.show', compact('reservasi'));
    }
}