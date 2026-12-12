<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class CheckInControllerAdmin extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $checkin = Pemesanan::with(['user', 'kamar'])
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

        return view('admin.checkin.index', compact('checkin', 'search'));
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