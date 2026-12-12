<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PenggunaControllerAdmin extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $pengguna = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.pengguna.index', compact('pengguna', 'search'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'status' => 'required',
        ]);

        User::create($validated);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil ditambahkan.');
    }

    public function show(User $pengguna)
    {
        return view('admin.pengguna.show', compact('pengguna'));
    }

    public function edit(User $pengguna)
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'nullable',
            'no_hp' => 'nullable',
            'tanggal_lahir' => 'nullable',
            'alamat' => 'nullable',
            'instansi' => 'nullable',
            'status' => 'required',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $pengguna->update($validated);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil dihapus.');
    }
}