<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class CheckOutControllerUser extends Controller
{
    public function index()
    {
        $pemesanan = Pemesanan::all();

        return view('user.checkout.index', compact('pemesanan'));
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        return view('user.checkout.show', compact('pemesanan'));
    }

    public function ajukan(Request $request, $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        $pemesanan->update([
            'status' => 'menunggu_checkout',
            'catatan' => $request->catatan ?? $pemesanan->catatan,
        ]);

        return redirect()->route('user.checkout.index')
            ->with('success', 'Pengajuan check-out berhasil dikirim.');
    }
}