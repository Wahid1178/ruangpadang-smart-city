<?php

namespace App\Http\Controllers;

class TentangController extends Controller
{
    public function index()
    {
        return view('pages.tentang.index');
    }

    public function kontak()
    {
        return view('pages.tentang.kontak');
    }
}
