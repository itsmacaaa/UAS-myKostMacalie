<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananControllerAdmin extends Controller
{
    public function index()
    {
        $pemesanan = Pemesanan::with(['user', 'kamar'])->orderBy('id', 'asc')->get();

        return view('admin.pemesanan.index', compact('pemesanan'));
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with(['user', 'kamar', 'pembayaran'])->findOrFail($id);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()
            ->with('success', 'Status pemesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        $pemesanan->delete();

        return redirect()->route('admin.pemesanan.index')
            ->with('success', 'Data pemesanan berhasil dihapus.');
    }
}