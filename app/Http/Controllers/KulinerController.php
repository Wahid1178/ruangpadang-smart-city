<?php

namespace App\Http\Controllers;

class KulinerController extends Controller
{
    public function index()
    {
        return view('pages.kuliner.index');
    }

    public function show(string $slug)
    {
        $restoran = [
            'slug' => $slug,
            'nama' => 'RM Selamat',
        ];

        return view('pages.kuliner.show', compact('restoran'));
    }
}
