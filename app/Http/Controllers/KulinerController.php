<?php

namespace App\Http\Controllers;
use App\Models\Kuliner;

class KulinerController extends Controller
{
    public function index()
{
    $kuliners = Kuliner::where('status', 'aktif')->latest()->paginate(12);
    return view('pages.kuliner.index', compact('kuliners'));
}

public function show(string $slug)
{
    $kuliner = Kuliner::where('slug', $slug)->firstOrFail();
    return view('pages.kuliner.show', compact('kuliner'));
}
}
