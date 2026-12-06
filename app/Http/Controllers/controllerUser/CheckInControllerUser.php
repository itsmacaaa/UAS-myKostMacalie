<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class CheckInControllerUser extends Controller
{
    public function index()
    {
        $pemesanan = Pemesanan::all();

        return view('user.checkin.index', compact('pemesanan'));
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        return view('user.checkin.show', compact('pemesanan'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        $pemesanan->update([
            'status' => 'check_in',
            'catatan' => $request->catatan ?? $pemesanan->catatan,
        ]);

        return redirect()->route('user.checkin.index')
            ->with('success', 'Check-in berhasil dikonfirmasi.');
    }
}