<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * MODUL KULINER — usaha kuliner khas Minang (laporan Bulan Derby, Tabel 3.24 "usaha_kuliner").
 * Tabel fisiknya `usahas`; usaha hanya tampil ke publik bila status_verifikasi = disetujui.
 */
class Usaha extends Model
{
    protected $table = 'usahas';

    public const KECAMATAN = [
        'Bungus Teluk Kabung', 'Koto Tangah', 'Kuranji', 'Lubuk Begalung', 'Lubuk Kilangan', 'Nanggalo',
        'Padang Barat', 'Padang Selatan', 'Padang Timur', 'Padang Utara', 'Pauh',
    ];

    protected $fillable = [
        'user_id', 'nama', 'slug', 'kategori', 'alamat', 'kecamatan', 'deskripsi', 'jam_operasional', 'foto',
        'latitude', 'longitude', 'osm_type', 'osm_id', 'telepon', 'website',
        'status_verifikasi', 'catatan_verifikasi', 'diverifikasi_oleh', 'diverifikasi_pada',
        'rating_rata', 'jumlah_ulasan',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'rating_rata' => 'float',
        'jumlah_ulasan' => 'integer',
        'diverifikasi_pada' => 'datetime',
    ];

    public function scopePublik(Builder $q): Builder
    {
        return $q->where('status_verifikasi', 'disetujui');
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    /** Menu yang tampil ke publik: disetujui admin & tersedia. */
    public function menuPublik(): HasMany
    {
        return $this->hasMany(Menu::class)->where('status', 'disetujui')->where('tersedia', true)->orderBy('harga');
    }

    /** Ulasan kuliner disimpan di tabel bersama `ulasan` (jenis = kuliner), sama seperti wisata. */
    public function ulasan(): HasMany
    {
        return $this->hasMany(UlasanWisata::class, 'referensi_id')->where('jenis', 'kuliner');
    }

    /** Integrasi Modul Event: event yang diikuti usaha ini (tabel pivot event_usaha). */
    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_usaha', 'usaha_id', 'event_id')->withTimestamps();
    }

    public function makananKhas()
    {
        return MakananKhas::whereIn('id', $this->menus()->whereNotNull('makanan_khas_id')->pluck('makanan_khas_id'));
    }

    /** Alias agar kode lama (nama_usaha di laporan) tetap jalan. */
    public function getNamaUsahaAttribute(): ?string
    {
        return $this->nama;
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && (str_starts_with($this->foto, 'http') || is_file(public_path(ltrim($this->foto, '/')))
            || is_file(public_path('images/' . ltrim($this->foto, '/'))) || is_file(storage_path('app/public/' . ltrim($this->foto, '/'))))) {
            $path = is_file(public_path('images/' . ltrim($this->foto, '/'))) ? 'images/' . ltrim($this->foto, '/') : $this->foto;

            return media_url($path);
        }

        return asset(self::fotoCadangan($this->kategori, (int) $this->id));
    }

    /** Foto cadangan bertema kuliner agar setiap kartu selalu bergambar. */
    public static function fotoCadangan(?string $kategori, int $seed): string
    {
        $kategori = strtolower((string) $kategori);
        $pool = match (true) {
            str_contains($kategori, 'cafe'), str_contains($kategori, 'kopi') => ['makanan-kopi-kawa-daun', 'makanan-es-durian', 'menu-teh-talua', 'menu-kelapa-muda'],
            str_contains($kategori, 'fast') => ['makanan-martabak-kubang', 'makanan-sate-padang', 'menu-pisang-goreng-5-pcs'],
            default => ['makanan-rendang', 'makanan-ayam-pop', 'makanan-gulai-kepala-ikan', 'makanan-nasi-kapau', 'makanan-soto-padang', 'makanan-dendeng-batokok', 'makanan-asam-padeh-ikan', 'makanan-lontong-pical'],
        };

        return 'images/seed/' . $pool[$seed % count($pool)] . '.jpg';
    }

    public function getHargaRangeAttribute(): ?string
    {
        $menus = $this->relationLoaded('menuPublik') ? $this->menuPublik : $this->menuPublik()->get();
        if ($menus->isEmpty()) {
            return null;
        }
        $min = (int) $menus->min('harga');
        $max = (int) $menus->max('harga');
        $fmt = fn ($v) => 'Rp' . number_format($v, 0, ',', '.');

        return $min === $max ? $fmt($min) : $fmt($min) . ' – ' . $fmt($max);
    }

    public function getPetunjukArahUrlAttribute(): string
    {
        return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
    }

    /** RatingService (laporan Bulan, class diagram): hitung ulang dari ulasan berstatus tampil. */
    public function hitungUlangRating(): void
    {
        $r = UlasanWisata::where('jenis', 'kuliner')->where('referensi_id', $this->id)->where('status', 'tampil')
            ->selectRaw('COUNT(*) n, COALESCE(AVG(rating),0) avg')->first();
        $this->forceFill(['jumlah_ulasan' => (int) $r->n, 'rating_rata' => round((float) $r->avg, 1)])->saveQuietly();
    }

    /** Kecamatan terdekat (perkiraan titik pusat) untuk data yang belum punya kecamatan. */
    public static function tebakKecamatan(?float $lat, ?float $lng): ?string
    {
        if (! $lat || ! $lng) {
            return null;
        }
        $pusat = [
            'Padang Barat' => [-0.9500, 100.3560], 'Padang Utara' => [-0.9150, 100.3600], 'Padang Selatan' => [-0.9750, 100.3800],
            'Padang Timur' => [-0.9450, 100.3800], 'Nanggalo' => [-0.9000, 100.3750], 'Kuranji' => [-0.9050, 100.4100],
            'Koto Tangah' => [-0.8300, 100.3600], 'Pauh' => [-0.9300, 100.4500], 'Lubuk Kilangan' => [-0.9600, 100.4500],
            'Lubuk Begalung' => [-0.9800, 100.4100], 'Bungus Teluk Kabung' => [-1.0500, 100.4000],
        ];
        $terbaik = null;
        $jarak = INF;
        foreach ($pusat as $nama => [$plat, $plng]) {
            $d = ($plat - $lat) ** 2 + ($plng - $lng) ** 2;
            if ($d < $jarak) {
                [$jarak, $terbaik] = [$d, $nama];
            }
        }

        return $terbaik;
    }
}
