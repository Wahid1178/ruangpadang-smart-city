<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MitraEvent;
use Illuminate\Http\Request;

class EventOversightController extends Controller
{
    public function index(Request $request)
    {
        $events = MitraEvent::with(['mitra', 'tickets'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->when($request->kategori, fn ($q) => $q->where('category', $request->kategori))
            ->latest()
            ->paginate(15);

        return view('admin.event.index', compact('events'));
    }
}
