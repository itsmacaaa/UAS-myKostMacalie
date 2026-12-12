<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckOutControllerUser extends Controller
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

        return view('user.checkout.index', compact('pemesanan'));
    }

    public function show($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $pemesanan = Pemesanan::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($pemesanan->status !== 'check_in') {
            return redirect()->route('user.checkout.index')
                ->with('error', 'Peringatan: Tidak boleh melakukan konfirmasi check-out karena status pemesanan belum check_in.');
        }

        return view('user.checkout.show', compact('pemesanan'));
    }

    public function ajukan(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $pemesanan = Pemesanan::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($pemesanan->status !== 'check_in') {
            return redirect()->route('user.checkout.index')
                ->with('error', 'Peringatan: Tidak boleh melakukan konfirmasi check-out karena status pemesanan belum check_in.');
        }

        $pemesanan->update([
            'status'  => 'menunggu_checkout',
            'catatan' => $request->catatan ?? $pemesanan->catatan,
        ]);

        return redirect()->route('user.checkout.index')
            ->with('success', 'Pengajuan check-out berhasil dikirim. Silakan tunggu proses admin.');
    }
}