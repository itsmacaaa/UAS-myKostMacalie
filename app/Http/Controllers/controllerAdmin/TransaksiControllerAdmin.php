<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class TransaksiControllerAdmin extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $transaksi = Pembayaran::with(['pemesanan.user', 'pemesanan.kamar'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_transaksi', 'like', "%{$search}%")
                        ->orWhere('metode_pembayaran', 'like', "%{$search}%")
                        ->orWhere('status_pembayaran', 'like', "%{$search}%")
                        ->orWhereHas('pemesanan', function ($pemesananQuery) use ($search) {
                            $pemesananQuery->where('kode_booking', 'like', "%{$search}%")
                                ->orWhereHas('user', function ($userQuery) use ($search) {
                                    $userQuery->where('name', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.transaksi.index', compact('transaksi', 'search'));
    }

    public function show($id)
    {
        $transaksi = Pembayaran::with(['pemesanan.user', 'pemesanan.kamar'])->findOrFail($id);

        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function verifikasi(Request $request, $id)
    {
        $transaksi = Pembayaran::findOrFail($id);
        $transaksi->update([
            'status_pembayaran' => 'lunas',
        ]);

        return redirect()->back()
            ->with('success', 'Transaksi berhasil diverifikasi.');
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_pembayaran' => 'required|string',
        ]);

        $transaksi = Pembayaran::findOrFail($id);
        $transaksi->update([
            'status_pembayaran' => $validated['status_pembayaran'],
        ]);

        return redirect()->back()
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $transaksi = Pembayaran::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Data transaksi berhasil dihapus.');
    }
}