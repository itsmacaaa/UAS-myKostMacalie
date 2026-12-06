<?php

namespace App\Http\Controllers\controllerAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilControllerAdmin extends Controller
{
    public function index()
    {
        $admin = Auth::user() ?? User::where('role', 'admin')->first();

        return view('admin.profil.index', compact('admin'));
    }

    public function edit()
    {
        $admin = Auth::user() ?? User::where('role', 'admin')->firstOrFail();

        return view('admin.profil.edit', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::user() ?? User::where('role', 'admin')->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $admin->id,
        ]);

        $admin->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }
}