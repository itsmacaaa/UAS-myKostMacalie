<?php

namespace App\Http\Controllers\controllerUmum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return view('user.profile.index');
    }
    public function edit()
    {
        return view('user.profile.edit');
    }
    public function update()
    {
        
    }
}
