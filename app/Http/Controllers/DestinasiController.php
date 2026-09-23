<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;

class DestinasiController extends Controller
{
    public function index()
    {
        $destinasi = Destinasi::where('status', 'aktif')
            ->latest()
            ->paginate(12);

        return view(
            'pages.destinasi.index',
            compact('destinasi')
        );
    }

    public function show(string $slug)
    {
        $destinasi = Destinasi::where('slug', $slug)
            ->firstOrFail();

        $terkait = Destinasi::where(
                'id',
                '!=',
                $destinasi->id
            )
            ->where('status', 'aktif')
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view(
            'pages.destinasi.show',
            compact('destinasi', 'terkait')
        );
    }
}
