<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class CheckOutControllerAdmin extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $checkout = Pemesanan::with(['user', 'kamar'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where('kode_booking', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kamar', function ($q) use ($search) {
                        $q->where('nama_kamar', 'like', "%{$search}%");
                    });
            })
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.checkout.index', compact('checkout', 'search'));
    }

    public function show($id)
    {
        $checkout = Pemesanan::with(['user', 'kamar'])->findOrFail($id);

        return view('admin.checkout.show', compact('checkout'));
    }

    public function konfirmasi($id)
    {
        $checkout = Pemesanan::with('kamar')->findOrFail($id);

        $checkout->update([
            'status' => 'selesai',
            'waktu_checkout' => now(),
        ]);

        if ($checkout->kamar) {
            $checkout->kamar->update([
                'status' => 'tersedia',
                'stok' => ($checkout->kamar->stok ?? 0) + 1,
            ]);
        }

        return redirect()->back()->with('success', 'Check-out penghuni berhasil dikonfirmasi.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $checkout = Pemesanan::with('kamar')->findOrFail($id);

        $checkout->update([
            'status' => $request->status,
        ]);

        if ($request->status === 'selesai' && $checkout->kamar) {
            $checkout->kamar->update([
                'status' => 'tersedia',
                'stok' => ($checkout->kamar->stok ?? 0) + 1,
            ]);
        }

        return redirect()->back()->with('success', 'Data check-out berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $checkout = Pemesanan::findOrFail($id);
        $checkout->delete();

        return redirect()->route('admin.checkout.index')->with('success', 'Data check-out berhasil dihapus.');
    }
}