<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananControllerAdmin extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $pemesanan = Pemesanan::with(['user', 'kamar'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_booking', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('kamar', function ($kamarQuery) use ($search) {
                            $kamarQuery->where('nama_kamar', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.pemesanan.index', compact('pemesanan', 'search'));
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