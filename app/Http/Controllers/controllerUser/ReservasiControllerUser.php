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
                ->with('error', 'Silakan login terlebih dahulu sebelum melakukan reservasi.');
        }

        $kamar = Kamar::all();
        $selectedKamarId = $request->query('kamar_id');

        return view('user.reservasi.create', compact('kamar', 'selectedKamarId'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu sebelum melakukan reservasi.');
        }

        $request->validate([
            'kamar_id'           => 'required',
            'tanggal_mulai'      => 'required',
            'durasi_bulan'       => 'required',
            'no_telepon'         => 'nullable|string|max:30',
            'tanggal_lahir'      => 'nullable|date',
            'pekerjaan_instansi' => 'nullable|string|max:255',
            'alamat'             => 'nullable|string',
        ]);

        $kamar = Kamar::findOrFail($request->kamar_id);

        if ($kamar->stok <= 0) {
            return redirect()->back()
                ->with('error', 'Maaf, kamar ini sudah dipesan dan stoknya sudah habis.');
        }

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

        $user = Auth::user();
        $user->update([
            'no_telepon'         => $request->no_telepon ?? $user->no_telepon,
            'tanggal_lahir'      => $request->tanggal_lahir ?? $user->tanggal_lahir,
            'pekerjaan_instansi' => $request->pekerjaan_instansi ?? $user->pekerjaan_instansi,
            'alamat'             => $request->alamat ?? $user->alamat,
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