<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class CheckInControllerAdmin extends Controller
{
    public function index()
    {
        $checkin = Pemesanan::with(['user', 'kamar'])->orderBy('id', 'asc')->get();

        return view('admin.checkin.index', compact('checkin'));
    }

    public function show($id)
    {
        $checkin = Pemesanan::with(['user', 'kamar'])->findOrFail($id);

        return view('admin.checkin.show', compact('checkin'));
    }

    public function konfirmasi(Request $request, $id)
    {
        $checkin = Pemesanan::findOrFail($id);
        $checkin->update([
            'status' => 'check_in',
            'waktu_checkin' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Check-in penghuni berhasil dikonfirmasi.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        $checkin = Pemesanan::findOrFail($id);
        $checkin->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()
            ->with('success', 'Data check-in berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $checkin = Pemesanan::findOrFail($id);
        $checkin->delete();

        return redirect()->route('admin.checkin.index')
            ->with('success', 'Data check-in berhasil dihapus.');
    }
}