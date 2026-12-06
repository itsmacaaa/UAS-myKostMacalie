<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;

class PemesananControllerUser extends Controller
{
    public function index()
    {
        $pemesanan = Pemesanan::with(['user', 'kamar'])
            ->where('user_id', Auth::id())
            ->orderBy('id', 'asc')
            ->get();

        return view('user.pemesanan.index', compact('pemesanan'));
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with(['user', 'kamar', 'pembayaran'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.pemesanan.show', compact('pemesanan'));
    }
}