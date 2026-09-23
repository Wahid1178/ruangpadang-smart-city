<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\MitraEvent;
use App\Models\MitraEventTicket;
use Illuminate\Http\Request;

class EventTicketController extends Controller
{
    public function store(Request $request, MitraEvent $event)
    {
        abort_unless($event->mitra_id === auth()->user()->mitra->id, 403);

        $data = $this->validated($request);
        $event->tickets()->create($data);

        return back()->with('success', 'Jenis tiket berhasil ditambahkan.');
    }

    public function update(Request $request, MitraEventTicket $ticket)
    {
        abort_unless($ticket->event->mitra_id === auth()->user()->mitra->id, 403);

        $ticket->update($this->validated($request));

        return back()->with('success', 'Jenis tiket berhasil diperbarui.');
    }

    public function destroy(MitraEventTicket $ticket)
    {
        abort_unless($ticket->event->mitra_id === auth()->user()->mitra->id, 403);
        $ticket->delete();

        return back()->with('success', 'Jenis tiket berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'sales_start' => 'nullable|date',
            'sales_end' => 'nullable|date|after_or_equal:sales_start',
            'status' => 'required|in:active,inactive,sold_out',
        ]);
    }
}
