<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('pages.auth.login');
    }

    public function authenticate(Request $request)
    {
        // Sementara redirect dulu, nanti bisa ditambah logika login
        return redirect()->route('home')->with('success', 'Berhasil masuk');
    }

    public function logout(Request $request)
    {
        return redirect()->route('home');
    }
}
