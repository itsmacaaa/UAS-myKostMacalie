<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // mengetahui siapa user/penghuni yg sedang mengunjungi

class CheckInControllerUser extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $pemesanan = Pemesanan::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.checkin.index', compact('pemesanan'));
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        if ($pemesanan->status !== 'siap_check_in') {
            return redirect()->route('user.checkin.index')
                ->with('error', 'Tidak boleh melakukan konfirmasi check-in karena status pemesanan belum siap check-in.');
        }

        return view('user.checkin.show', compact('pemesanan'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        if ($pemesanan->status !== 'siap_check_in') {
            return redirect()->route('user.checkin.index')
                ->with('error', 'Tidak boleh melakukan konfirmasi check-in karena status pemesanan belum siap check-in.');
        }

        $pemesanan->update([
            'status' => 'check_in',
            'catatan' => $request->catatan ?? $pemesanan->catatan,
        ]);

        if ($pemesanan->kamar) {
            $pemesanan->kamar->update([
                'status' => 'penuh',
                'stok'   => 0,
            ]);
        }

        return redirect()->route('user.checkin.index')
            ->with('success', 'Check-in berhasil dikonfirmasi. Silakan konfirmasi kembali kepada WhatsApp yang sudah tertera di kontak!');
    }
}