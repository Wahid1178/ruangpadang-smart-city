<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'organizer_name',
        'tagline',
        'description',
        'venue_name',
        'address',
        'latitude',
        'longitude',
        'banner_url',
        'photos',
        'ticket_types',
        'start_date',
        'end_date',
        'daily_start_time',
        'daily_end_time',
        'is_national_calendar',
        'status',
        'mitra_id',
    ];

    protected $casts = [
        'start_date'           => 'date',
        'end_date'             => 'date',
        'latitude'             => 'float',
        'longitude'            => 'float',
        'photos'               => 'array',
        'ticket_types'         => 'array',
        'is_national_calendar' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(function (Event $event) {
            if (!Schema::hasTable('event_ticket_types')) {
                return;
            }

            $tiers = is_array($event->ticket_types) ? $event->ticket_types : [];

            if (Schema::hasTable('mitra_events')) {
                $mitraEvent = MitraEvent::query()
                    ->where(function ($q) use ($event) {
                        if (!empty($event->slug)) {
                            $q->orWhere('slug', $event->slug);
                        }
                        if (!empty($event->title)) {
                            $q->orWhere('title', $event->title);
                        }
                    })
                    ->orderByDesc('id')
                    ->first();

                if ($mitraEvent && is_array($mitraEvent->ticket_types) && count($mitraEvent->ticket_types) > 0) {
                    $tiers = $mitraEvent->ticket_types;

                    if (Schema::hasColumn('events', 'ticket_types')) {
                        DB::table('events')
                            ->where('id', $event->id)
                            ->update(['ticket_types' => json_encode($tiers)]);
                    }
                }
            }

            if (empty($tiers)) {
                return;
            }

            $ttCols        = Schema::getColumnListing('event_ticket_types');
            $existingTypes = DB::table('event_ticket_types')
                ->where('event_id', $event->id)
                ->get();

            $newNamesLower = collect($tiers)
                ->map(fn ($t) => strtolower(trim((string) ($t['name'] ?? ''))))
                ->filter()
                ->values()
                ->all();

            // Hapus atau nonaktifkan jenis tiket lama yang sudah tidak ada di daftar terbaru
            foreach ($existingTypes as $oldType) {
                $oldNameLower = strtolower(trim((string) ($oldType->name ?? '')));
                if (!in_array($oldNameLower, $newNamesLower, true)) {
                    $hasBooking = Schema::hasTable('event_ticket_items')
                        && DB::table('event_ticket_items')->where('ticket_type_id', $oldType->id)->exists();

                    if (!$hasBooking && (int) ($oldType->sold_count ?? 0) === 0) {
                        DB::table('event_ticket_types')->where('id', $oldType->id)->delete();
                    } elseif (in_array('is_active', $ttCols, true)) {
                        DB::table('event_ticket_types')
                            ->where('id', $oldType->id)
                            ->update(['is_active' => 0, 'updated_at' => now()]);
                    }
                }
            }

            // Insert atau update setiap jenis tiket terbaru
            foreach ($tiers as $tier) {
                $name = trim((string) ($tier['name'] ?? ''));
                if ($name === '') {
                    continue;
                }

                $qVal  = $tier['quota'] ?? null;
                $quota = ($qVal !== '' && $qVal !== null) ? max(0, (int) $qVal) : null;
                $price = max(0, (float) ($tier['price'] ?? 0));

                $existingMatch = DB::table('event_ticket_types')
                    ->where('event_id', $event->id)
                    ->whereRaw('LOWER(TRIM(name)) = ?', [strtolower($name)])
                    ->first();

                $row = [
                    'name'  => $name,
                    'price' => $price,
                ];

                if (in_array('quota', $ttCols, true)) {
                    $row['quota'] = $quota;
                }
                if (in_array('description', $ttCols, true)) {
                    $row['description'] = $tier['description'] ?? null;
                }
                if (in_array('is_active', $ttCols, true)) {
                    $row['is_active'] = 1;
                }
                if (in_array('updated_at', $ttCols, true)) {
                    $row['updated_at'] = now();
                }

                if ($existingMatch) {
                    DB::table('event_ticket_types')
                        ->where('id', $existingMatch->id)
                        ->update($row);
                } else {
                    $row['event_id'] = $event->id;
                    if (in_array('created_at', $ttCols, true)) {
                        $row['created_at'] = now();
                    }
                    DB::table('event_ticket_types')->insert($row);
                }
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class, 'mitra_id');
    }

    public function ticketTypes()
    {
        return $this->hasMany(EventTicketType::class);
    }

    public function bookings()
    {
        return $this->hasMany(EventBooking::class);
    }

    /** Integrasi Modul Wisata: destinasi tempat event berlangsung (laporan Clarissa, Tabel 3.37). */
    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

    /** Alias nama lama yang dipakai modul wisata. */
    public function wisata()
    {
        return $this->destinasi();
    }

    /** Integrasi Modul Kuliner: usaha kuliner peserta event. */
    public function usahas()
    {
        return $this->belongsToMany(Usaha::class, 'event_usaha', 'event_id', 'usaha_id')->withTimestamps();
    }

    public function scopeTampil($q)
    {
        return $q->whereIn('status', ['upcoming', 'ongoing']);
    }

    public function scopeMendatang($q)
    {
        return $q->whereIn('status', ['upcoming', 'ongoing'])
            ->where(fn ($w) => $w->whereDate('end_date', '>=', now())->orWhere(fn ($x) => $x->whereNull('end_date')->whereDate('start_date', '>=', now())));
    }

    /** Gambar event — selalu ada (banner, foto galeri, cover mitra, atau foto cadangan). */
    public function getGambarUrlAttribute(): string
    {
        $kandidat = array_merge([$this->banner_url], is_array($this->photos) ? $this->photos : []);
        foreach ($kandidat as $p) {
            if (! $p || ! is_string($p)) {
                continue;
            }
            if (preg_match('#^https?://#', $p)) {
                if (! str_contains($p, 'google.com/imgres')) {
                    return $p;
                }
                continue;
            }
            $bersih = ltrim($p, '/');
            if (is_file(public_path($bersih))) {
                return asset($bersih);
            }
            if (is_file(storage_path('app/public/' . preg_replace('#^storage/#', '', $bersih)))) {
                return asset('storage/' . preg_replace('#^storage/#', '', $bersih));
            }
        }

        $pool = glob(public_path('images/seed/event-*.jpg')) ?: [];
        if ($pool) {
            sort($pool);

            return asset('images/seed/' . basename($pool[((int) $this->id) % count($pool)]));
        }

        return asset('images/seed/site-event.jpg');
    }
}
