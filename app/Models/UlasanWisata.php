<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tabel bersama `ulasan` untuk ulasan & rating Wisata dan Kuliner
 * (laporan Clarissa Tabel 3.36, laporan Bulan Tabel 3.27).
 * jenis = wisata | kuliner | event, referensi_id = id objek, status = tampil | disembunyikan.
 */
class UlasanWisata extends Model
{
    protected $table = 'ulasan';

    protected $fillable = [
        'jenis',
        'referensi_id',
        'user_id',
        'pendaftaran_tiket_id',
        'nama',
        'rating',
        'komentar',
        'status',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeTampil(Builder $q): Builder
    {
        return $q->where('status', 'tampil');
    }

    public function scopeJenis(Builder $q, string $jenis): Builder
    {
        return $q->where('jenis', $jenis);
    }

    /** Objek yang diulas: Destinasi (wisata), Usaha (kuliner), atau Event. */
    public function getObjekAttribute()
    {
        return match ($this->jenis) {
            'wisata' => Destinasi::find($this->referensi_id),
            'kuliner' => Usaha::find($this->referensi_id),
            'event' => Event::find($this->referensi_id),
            default => null,
        };
    }

    public function getUlasanableAttribute()
    {
        return $this->objek;
    }

    public function getJudulObjekAttribute(): string
    {
        $o = $this->objek;

        return $o?->nama ?? $o?->title ?? '(dihapus)';
    }

    public function getUrlObjekAttribute(): ?string
    {
        $o = $this->objek;
        if (! $o) {
            return null;
        }

        return match ($this->jenis) {
            'wisata' => route('wisata.show', $o),
            'kuliner' => route('kuliner.show', $o->id),
            'event' => route('event.show', $o->slug),
            default => null,
        };
    }

    /** Hitung ulang rating objek setelah ulasan berubah / dimoderasi. */
    public function sinkronRatingObjek(): void
    {
        $o = $this->objek;
        if ($o && method_exists($o, 'hitungUlangRating')) {
            $o->hitungUlangRating();
        }
    }
}
