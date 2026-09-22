<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function register()
    {
        return view('pages.mitra.register');
    }

    public function store(Request $request)
    {
        return redirect()->route('mitra.dashboard')
            ->with('success', 'Pendaftaran mitra berhasil dikirim!');
    }

    public function dashboard()
    {
        return view('pages.mitra.dashboard');
    }
}
