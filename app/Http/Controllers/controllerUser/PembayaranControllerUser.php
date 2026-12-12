<?php

namespace App\Http\Controllers\controllerUser;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PembayaranControllerUser extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::orderBy('id', 'desc')->get();

        return view('user.pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $pemesanan = Pemesanan::where('user_id', auth()->id())->get();

        return view('user.pembayaran.create', compact('pemesanan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pemesanan_id'      => 'required',
            'metode_pembayaran' => 'required',
            'jumlah_bayar'      => 'required',
            'bukti_pembayaran'  => 'required|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx|max:5120',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        }

        $pembayaran = Pembayaran::create([
            'pemesanan_id'      => $request->pemesanan_id,
            'kode_transaksi'    => 'TRX-' . rand(1000, 9999),
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah_bayar'      => $request->jumlah_bayar,
            'bukti_pembayaran'  => $buktiPath,
            'status_pembayaran' => 'menunggu_verifikasi',
            'catatan'           => $request->catatan,
        ]);

        $pemesanan = Pemesanan::find($request->pemesanan_id);
        if ($pemesanan) {
            $pemesanan->update([
                'status' => 'menunggu_verifikasi',
            ]);
        }

        return redirect()->route('user.pembayaran.detail', $pembayaran->id)
            ->with('success', 'Pembayaran berhasil dikirim.');
    }
    
    public function riwayat()
    {
        $pembayaran = Pembayaran::orderBy('id', 'desc')->get();

        return view('user.pembayaran.riwayat', compact('pembayaran'));
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        return view('user.pembayaran.show', compact('pembayaran'));
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return redirect()->route('user.pembayaran.index')
            ->with('success', 'Riwayat pembayaran berhasil dihapus.');
    }
}