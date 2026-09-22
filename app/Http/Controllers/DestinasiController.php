<?php

namespace App\Http\Controllers;
use App\Models\Destinasi;

class DestinasiController extends Controller
{
    public function index()
{
    $destinasi = Destinasi::latest()->paginate(12);
    return view('pages.destinasi.index', compact('destinasi'));
}

    public function show(string $slug)
    {
        $destinasi = [
            'slug' => $slug,
            'nama' => 'Pantai Air Manis',
            'lokasi' => 'Padang Selatan',
        ];

        return view('pages.destinasi.show', compact('destinasi'));
    }
}
