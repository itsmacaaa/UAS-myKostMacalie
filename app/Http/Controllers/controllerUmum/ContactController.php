<?php

namespace App\Http\Controllers\controllerUmum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('user.contact');
    }

    public function kirimPesan(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|max:255',
            'no_hp'  => 'nullable|string|max:30',
            'subjek' => 'required|string|max:255',
            'pesan'  => 'required|string',
        ]);

        return redirect()->back()->with('success', 'Pesan kamu berhasil dikirim.');
    }
}