<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Destinasi extends Model
{
    protected $table = 'destinasi';

    protected $fillable = [
        'kategori_id',
        'pengelola_id',
        'created_by',
        'diverifikasi_oleh',
        'nama',
        'slug',
        'deskripsi',
        'alamat',
        'latitude',
        'longitude',
        'jam_operasional',
        'harga_tiket',
        'kontak',
        'rating_rata',
        'jumlah_ulasan',
        'is_published',
        'status_verifikasi',
        'catatan_verifikasi',
        'diverifikasi_pada',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'rating_rata' => 'float',
        'jumlah_ulasan' => 'integer',
        'is_published' => 'boolean',
        'diverifikasi_pada' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublik(Builder $query): Builder
    {
        return $query->where('status_verifikasi', 'disetujui')
            ->where('is_published', true);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function pengelola(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengelola_id');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(FotoDestinasi::class, 'destinasi_id');
    }

    public function sampul(): HasOne
    {
        return $this->hasOne(FotoDestinasi::class, 'destinasi_id')
            ->where('is_sampul', true)
            ->latest('id');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(UlasanWisata::class, 'referensi_id')
            ->where('jenis', 'wisata');
    }

    /** Integrasi Modul Event: event yang berlokasi di destinasi ini (events.destinasi_id). */
    public function event(): HasMany
    {
        return $this->hasMany(Event::class, 'destinasi_id');
    }

    public function events(): HasMany
    {
        return $this->event();
    }

    /** RatingService: hitung ulang dari ulasan berstatus tampil (FR-11). */
    public function hitungUlangRating(): void
    {
        $r = UlasanWisata::where('jenis', 'wisata')->where('referensi_id', $this->id)->where('status', 'tampil')
            ->selectRaw('COUNT(*) n, COALESCE(AVG(rating),0) avg')->first();
        $this->forceFill(['jumlah_ulasan' => (int) $r->n, 'rating_rata' => round((float) $r->avg, 1)])->saveQuietly();
    }

    public function getSampulUrlAttribute(): string
    {
        $foto = $this->relationLoaded('sampul') ? $this->sampul : $this->sampul()->first();
        $foto ??= $this->relationLoaded('foto') ? $this->foto->first() : $this->foto()->first();

        return media_url($foto?->path);
    }

    public function getPetunjukArahUrlAttribute(): string
    {
        return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
    }
    /** Harga tiket numerik dari teks `harga_tiket` ("Rp10.000", "Rp25.000 + sewa kapal", "Gratis") untuk e-retribusi. */
    public function getHargaAngkaAttribute(): int
    {
        if (! $this->harga_tiket || str_contains(strtolower($this->harga_tiket), 'gratis')) {
            return 0;
        }

        return preg_match('/(\d[\d.]*)/', $this->harga_tiket, $m) ? (int) str_replace('.', '', $m[1]) : 0;
    }
}
