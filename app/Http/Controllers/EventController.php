<?php

namespace App\Http\Controllers;

class EventController extends Controller
{
    public function index()
{
    return view('pages.event.index');
}

public function kalender()
{
    return view('pages.event.kalender');
}

public function tiket($kode = null)
{
    return view('pages.event.tiket', compact('kode'));
}
}
