<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\MitraEvent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventOversightController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $q      = trim((string) $request->get('q', ''));

        // 1. Query Pengajuan Event dari Mitra
        $mitraQuery = MitraEvent::with('mitra')->latest();

        if ($q !== '') {
            $mitraQuery->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%");
            });
        }

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $mitraQuery->where('verification_status', $status);
        }

        $events = $status === 'official'
            ? MitraEvent::whereRaw('1 = 0')->paginate(10)->withQueryString()
            : $mitraQuery->paginate(10)->withQueryString();

        // 2. Query Event Resmi / Buatan Admin (tabel events)
        $officialQuery = Event::withCount('ticketTypes')->latest();

        if ($q !== '') {
            $officialQuery->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('venue_name', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%")
                    ->orWhere('organizer_name', 'like', "%{$q}%");
            });
        }

        $officialEvents = in_array($status, ['all', 'official'], true)
            ? $officialQuery->get()
            : collect();

        $stats = [
            'total'    => MitraEvent::count(),
            'approved' => MitraEvent::where('verification_status', 'approved')->count(),
            'pending'  => MitraEvent::where('verification_status', 'pending')->count(),
            'rejected' => MitraEvent::where('verification_status', 'rejected')->count(),
            'official' => Event::count(),
        ];

        return view('admin.event.index', compact('events', 'officialEvents', 'stats', 'status'));
    }

    public function create()
    {
        return view('admin.event.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                => 'required|string|max:255',
            'tagline'              => 'nullable|string|max:255',
            'description'          => 'nullable|string',
            'organizer_name'       => 'nullable|string|max:255',
            'venue_name'           => 'required|string|max:255',
            'address'              => 'nullable|string',
            'latitude'             => 'nullable|numeric|between:-90,90',
            'longitude'            => 'nullable|numeric|between:-180,180',
            'start_date'           => 'required|date',
            'end_date'             => 'nullable|date|after_or_equal:start_date',
            'daily_start_time'     => 'nullable',
            'daily_end_time'       => 'nullable',
            'status'               => 'nullable|string|in:draft,published,upcoming,ongoing,completed,finished',
            'is_national_calendar' => 'nullable|boolean',
            'banner_url'           => 'nullable|image|max:2048',
            'photos'               => 'nullable|array',
            'photos.*'             => 'image|max:2048',
        ]);

        $slug         = Str::slug($validated['title']);
        $originalSlug = $slug;
        $count        = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        $validated['slug'] = $slug;

        if ($request->hasFile('banner_url')) {
            $validated['banner_url'] = $request->file('banner_url')->store('events/banners', 'public');
        } else {
            $validated['banner_url'] = '';
        }

        // Simpan galeri foto tambahan jika ada
        $storedPhotos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photoFile) {
                if ($photoFile && $photoFile->isValid()) {
                    $storedPhotos[] = $photoFile->store('events/gallery', 'public');
                }
            }
        }

        $validated['address']              = filled($validated['address'] ?? null) ? $validated['address'] : $validated['venue_name'];
        $validated['organizer_name']       = filled($validated['organizer_name'] ?? null) ? $validated['organizer_name'] : 'Dispar Kota Padang';
        $validated['end_date']             = $validated['end_date'] ?? $validated['start_date'];
        $validated['status']               = $this->normalizeEventStatus($validated['status'] ?? null, $validated['start_date'], $validated['end_date']);
        $validated['is_national_calendar'] = $request->boolean('is_national_calendar');

        unset($validated['photos']);

        $event = new Event($validated);
        $this->assignPhotosAttribute($event, $storedPhotos);
        $event->save();

        return redirect()
            ->route('admin.event.edit', $event)
            ->with('success', 'Event berhasil ditambahkan. Anda dapat mengelola tipe tiket atau galeri foto di bawah ini.');
    }

    public function show(MitraEvent $mitraEvent)
    {
        $mitraEvent->load('mitra');

        $publishedEvent = Event::where('title', $mitraEvent->title)
            ->whereDate('start_date', $mitraEvent->start_date)
            ->first();

        return view('admin.event.show', [
            'event'          => $mitraEvent,
            'publishedEvent' => $publishedEvent,
        ]);
    }

    public function edit(Event $event)
    {
        $event->load('ticketTypes');

        return view('admin.event.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title'                => 'required|string|max:255',
            'tagline'              => 'nullable|string|max:255',
            'description'          => 'nullable|string',
            'organizer_name'       => 'nullable|string|max:255',
            'venue_name'           => 'required|string|max:255',
            'address'              => 'nullable|string',
            'latitude'             => 'nullable|numeric|between:-90,90',
            'longitude'            => 'nullable|numeric|between:-180,180',
            'start_date'           => 'required|date',
            'end_date'             => 'nullable|date|after_or_equal:start_date',
            'daily_start_time'     => 'nullable',
            'daily_end_time'       => 'nullable',
            'status'               => 'nullable|string|in:draft,published,upcoming,ongoing,completed,finished',
            'is_national_calendar' => 'nullable|boolean',
            'banner_url'           => 'nullable|image|max:2048',
            'photos'               => 'nullable|array',
            'photos.*'             => 'image|max:2048',
            'remove_photos'        => 'nullable|array',
            'remove_photos.*'      => 'string',
        ]);

        if ($event->title !== $validated['title']) {
            $slug         = Str::slug($validated['title']);
            $originalSlug = $slug;
            $count        = 1;
            while (Event::where('slug', $slug)->where('id', '!=', $event->id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            $validated['slug'] = $slug;
        }

        // Ganti banner utama & hapus file lama dari storage
        if ($request->hasFile('banner_url')) {
            if (! empty($event->banner_url) && ! Str::startsWith($event->banner_url, ['http://', 'https://'])) {
                Storage::disk('public')->delete(ltrim($event->banner_url, '/'));
            }
            $validated['banner_url'] = $request->file('banner_url')->store('events/banners', 'public');
        } else {
            unset($validated['banner_url']);
        }

        // Kelola galeri foto (hapus yang dicentang + tambah yang baru diunggah)
        $existingPhotos = $this->extractPhotosArray($event);
        $toRemove       = $request->input('remove_photos', []);

        if (is_array($toRemove) && count($toRemove) > 0) {
            foreach ($toRemove as $removePath) {
                if (! Str::startsWith($removePath, ['http://', 'https://'])) {
                    Storage::disk('public')->delete(ltrim($removePath, '/'));
                }
            }
            $existingPhotos = array_values(array_diff($existingPhotos, $toRemove));
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photoFile) {
                if ($photoFile && $photoFile->isValid()) {
                    $existingPhotos[] = $photoFile->store('events/gallery', 'public');
                }
            }
        }

        $validated['address']              = filled($validated['address'] ?? null) ? $validated['address'] : $validated['venue_name'];
        $validated['organizer_name']       = filled($validated['organizer_name'] ?? null) ? $validated['organizer_name'] : ($event->organizer_name ?: 'Dispar Kota Padang');
        $validated['end_date']             = $validated['end_date'] ?? $validated['start_date'];
        $validated['status']               = $this->normalizeEventStatus($validated['status'] ?? $event->status, $validated['start_date'], $validated['end_date']);
        $validated['is_national_calendar'] = $request->boolean('is_national_calendar');

        unset($validated['photos'], $validated['remove_photos']);

        $event->fill($validated);
        $this->assignPhotosAttribute($event, $existingPhotos);
        $event->save();

        return redirect()
            ->route('admin.event.edit', $event)
            ->with('success', 'Perubahan event berhasil disimpan.');
    }

    public function destroy(Request $request, $mitraEvent)
    {
        // Jika penghapusan berasal dari daftar Event Resmi / Buatan Admin (tabel events)
        if ($request->input('source') === 'official') {
            $event = Event::findOrFail($mitraEvent);

            if (! empty($event->banner_url) && ! Str::startsWith($event->banner_url, ['http://', 'https://'])) {
                Storage::disk('public')->delete(ltrim($event->banner_url, '/'));
            }
            foreach ($this->extractPhotosArray($event) as $photoPath) {
                if (! Str::startsWith($photoPath, ['http://', 'https://'])) {
                    Storage::disk('public')->delete(ltrim($photoPath, '/'));
                }
            }

            $event->delete();

            return redirect()
                ->route('admin.event.index', ['status' => 'official'])
                ->with('success', 'Event resmi berhasil dihapus.');
        }

        // Penghapusan pengajuan MitraEvent
        $record = MitraEvent::findOrFail($mitraEvent);
        $record->delete();

        return redirect()
            ->route('admin.event.index')
            ->with('success', 'Pengajuan event mitra berhasil dihapus.');
    }

    public function approve(MitraEvent $mitraEvent)
    {
        $mitraEvent->load('mitra');

        DB::transaction(function () use ($mitraEvent) {
            $mitraEvent->update([
                'verification_status' => 'approved',
                'rejection_reason'    => null,
            ]);

            $event = Event::firstOrNew([
                'title'      => $mitraEvent->title,
                'start_date' => $mitraEvent->start_date,
            ]);

            if (! $event->exists) {
                $slug         = Str::slug($mitraEvent->title);
                $originalSlug = $slug;
                $count        = 1;
                while (Event::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }
                $event->slug = $slug;
            }

            $endDate     = $mitraEvent->end_date ?? $mitraEvent->start_date;
            $eventStatus = $this->normalizeEventStatus(null, $mitraEvent->start_date, $endDate);

            $locationText = trim((string) ($mitraEvent->location ?? '')) !== ''
                ? $mitraEvent->location
                : 'Kota Padang';

            $photosArray = is_array($mitraEvent->photos)
                ? $mitraEvent->photos
                : (is_string($mitraEvent->photos) ? (json_decode($mitraEvent->photos, true) ?: []) : []);
            $bannerPath  = $mitraEvent->cover_path ?? ($photosArray[0] ?? '');

            $event->fill([
                'description'          => $mitraEvent->description,
                'organizer_name'       => $mitraEvent->mitra->nama_usaha ?? $mitraEvent->mitra->name ?? $mitraEvent->mitra->nama ?? 'Mitra RuangPadang',
                'venue_name'           => $locationText,
                'address'              => $locationText,
                'latitude'             => $mitraEvent->latitude,
                'longitude'            => $mitraEvent->longitude,
                'end_date'             => $endDate,
                'daily_start_time'     => $mitraEvent->getAttribute('daily_start_time') ?? $mitraEvent->getAttribute('start_time') ?? '08:00:00',
                'daily_end_time'       => $mitraEvent->getAttribute('daily_end_time') ?? $mitraEvent->getAttribute('end_time') ?? '17:00:00',
                'banner_url'           => $bannerPath,
                'status'               => $eventStatus,
                'is_national_calendar' => false,
            ]);

            $this->assignPhotosAttribute($event, $photosArray);

            if (Schema::hasColumn('events', 'mitra_id')) {
                $event->mitra_id = $mitraEvent->mitra_id;
            }

            $event->save();

            if (! is_null($mitraEvent->price) || ! is_null($mitraEvent->quota)) {
                $event->ticketTypes()->updateOrCreate(
                    ['name' => 'Tiket / Voucher Reguler'],
                    [
                        'price'     => $mitraEvent->price ?? 0,
                        'quota'     => $mitraEvent->quota,
                        'is_active' => true,
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.event.show', $mitraEvent)
            ->with('success', 'Event berhasil disetujui dan dipublikasikan ke halaman wisatawan.');
    }

    public function reject(Request $request, MitraEvent $mitraEvent)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $mitraEvent->update([
            'verification_status' => 'rejected',
            'rejection_reason'    => $request->input('rejection_reason'),
        ]);

        return redirect()
            ->route('admin.event.show', $mitraEvent)
            ->with('success', 'Event berhasil ditolak.');
    }

    public function storeTicketType(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quota' => 'nullable|integer|min:0',
        ]);

        $event->ticketTypes()->create([
            'name'      => $validated['name'],
            'price'     => $validated['price'],
            'quota'     => $validated['quota'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Tipe tiket berhasil ditambahkan.');
    }

    public function destroyTicketType(Event $event, $ticketTypeId)
    {
        $ticketType = $event->ticketTypes()->findOrFail($ticketTypeId);
        $ticketType->delete();

        return back()->with('success', 'Tipe tiket berhasil dihapus.');
    }

    private function normalizeEventStatus(?string $requestedStatus, $startDate, $endDate): string
    {
        if (in_array($requestedStatus, ['draft', 'upcoming', 'ongoing', 'completed', 'finished', 'published'], true)) {
            return match ($requestedStatus) {
                'published' => 'upcoming',
                'finished'  => 'completed',
                default     => $requestedStatus,
            };
        }

        $end = $endDate ?? $startDate;
        if (now()->gt(Carbon::parse($end)->endOfDay())) {
            return 'completed';
        }
        if (now()->between(Carbon::parse($startDate)->startOfDay(), Carbon::parse($end)->endOfDay())) {
            return 'ongoing';
        }

        return 'upcoming';
    }

    private function extractPhotosArray(Event $event): array
    {
        $raw = $event->getAttribute('photos');
        if (is_array($raw)) {
            return array_values(array_filter($raw));
        }
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? array_values(array_filter($decoded)) : [];
        }
        return [];
    }

    private function assignPhotosAttribute(Event $event, array $photos): void
    {
        if (! Schema::hasColumn('events', 'photos')) {
            return;
        }
        $clean = array_values(array_filter($photos));
        $event->photos = $event->hasCast('photos') ? $clean : json_encode($clean);
    }
}
