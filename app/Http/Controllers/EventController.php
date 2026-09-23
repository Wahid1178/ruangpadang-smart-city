<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::whereIn('status', ['upcoming', 'ongoing'])
            ->orderBy('start_date')
            ->paginate(12);

        return view('pages.event.index', compact('events'));
    }

    public function kalender()
    {
        $events = Event::whereIn('status', ['upcoming', 'ongoing'])
            ->orderBy('start_date')
            ->get();

        return view('pages.event.kalender', compact('events'));
    }

    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->with(['ticketTypes' => function ($q) {
                $q->where('is_active', true);
            }])
            ->firstOrFail();

        return view('pages.event.show', compact('event'));
    }
}
