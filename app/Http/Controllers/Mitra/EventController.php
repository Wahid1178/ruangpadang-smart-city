<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraEvent;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = $request->user()->mitra->events()->withCount('tickets')->latest()->paginate(10);

        return view('mitra.event.index', compact('events'));
    }

    public function create()
    {
        return view('mitra.event.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('mitra/event', 'public');
        }

        $request->user()->mitra->events()->create($data);

        return redirect()->route('mitra.event.index')->with('success', 'Event berhasil dibuat.');
    }

    public function edit(MitraEvent $event)
    {
        $this->authorizeOwnership($event);

        return view('mitra.event.edit', compact('event'));
    }

    public function update(Request $request, MitraEvent $event)
    {
        $this->authorizeOwnership($event);

        $data = $this->validated($request);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('mitra/event', 'public');
        }

        $event->update($data);

        return redirect()->route('mitra.event.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function show(MitraEvent $event)
    {
        $this->authorizeOwnership($event);
        $event->load('tickets');

        return view('mitra.event.show', compact('event'));
    }

    public function destroy(MitraEvent $event)
    {
        $this->authorizeOwnership($event);
        $event->delete();

        return back()->with('success', 'Event berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:150',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,published,ongoing,completed,cancelled',
            'cover_image' => 'nullable|image|max:4096',
        ]);
    }

    private function authorizeOwnership(MitraEvent $event): void
    {
        abort_unless($event->mitra_id === auth()->user()->mitra->id, 403);
    }
}
