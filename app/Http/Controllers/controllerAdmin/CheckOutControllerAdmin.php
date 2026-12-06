<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class CheckOutControllerAdmin extends Controller
{
    public function index()
    {
        $checkout = Pemesanan::with(['user', 'kamar'])->orderBy('id', 'asc')->get();

        return view('admin.checkout.index', compact('checkout'));
    }

    public function show($id)
    {
        $checkout = Pemesanan::with(['user', 'kamar'])->findOrFail($id);

        return view('admin.checkout.show', compact('checkout'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $checkout = Pemesanan::findOrFail($id);
        $checkout->update([
            'status' => 'selesai',
            'waktu_checkout' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Check-out penghuni berhasil dikonfirmasi.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        $checkout = Pemesanan::findOrFail($id);
        $checkout->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()
            ->with('success', 'Data check-out berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $checkout = Pemesanan::findOrFail($id);
        $checkout->delete();

        return redirect()->route('admin.checkout.index')
            ->with('success', 'Data check-out berhasil dihapus.');
    }
}