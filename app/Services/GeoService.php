<?php

namespace App\Services;

use App\Models\Destinasi;
use App\Models\Event;
use App\Models\Usaha;
use App\Support\Kartu;
use Illuminate\Support\Collection;

/**
 * GeoService — titik integrasi antarmodul (laporan Clarissa FR-19/FR-21, laporan Bulan Gambar 3.3a).
 * Menghitung kedekatan Wisata ↔ Kuliner ↔ Event memakai rumus Haversine dari latitude/longitude.
 * Semua hasil dikembalikan dalam bentuk kartu (App\Support\Kartu) yang sudah berisi foto & tautan detail.
 */
class GeoService
{
    public function hitungJarak(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $r = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return round($r * 2 * asin(min(1.0, sqrt($a))), 2);
    }

    /** @param  float|object  $lat  koordinat lintang, atau objek yang punya latitude/longitude */
    public function wisataTerdekat($lat, $lng = null, float $radiusKm = 5, int $limit = 4, ?int $kecualiId = null): Collection
    {
        [$lat, $lng] = $this->koordinat($lat, $lng);
        if ($lat === null) {
            return collect();
        }

        return $this->urutkan(
            Destinasi::publik()->with(['kategori', 'sampul'])->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))->get(),
            $lat, $lng, $radiusKm, $limit, fn ($d, $j) => Kartu::wisata($d, $j)
        );
    }

    public function kulinerTerdekat($lat, $lng = null, float $radiusKm = 5, int $limit = 4, ?int $kecualiId = null): Collection
    {
        [$lat, $lng] = $this->koordinat($lat, $lng);
        if ($lat === null) {
            return collect();
        }

        return $this->urutkan(
            Usaha::publik()->with('menuPublik')->whereNotNull('latitude')->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))->get(),
            $lat, $lng, $radiusKm, $limit, fn ($u, $j) => Kartu::kuliner($u, $j)
        );
    }

    public function eventTerdekat($lat, $lng = null, float $radiusKm = 5, int $limit = 4, ?int $kecualiId = null): Collection
    {
        [$lat, $lng] = $this->koordinat($lat, $lng);
        if ($lat === null) {
            return collect();
        }

        return $this->urutkan(
            Event::mendatang()->with('ticketTypes')->whereNotNull('latitude')->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))->get(),
            $lat, $lng, $radiusKm, $limit, fn ($e, $j) => Kartu::event($e, $j)
        );
    }

    /** Destinasi terdekat dari sebuah titik (dipakai untuk menautkan event ke destinasi). */
    public function destinasiTerdekat(float $lat, float $lng, float $radiusKm = 0.5): ?Destinasi
    {
        return Destinasi::publik()->get()
            ->map(fn ($d) => [$d, $this->hitungJarak($lat, $lng, (float) $d->latitude, (float) $d->longitude)])
            ->filter(fn ($x) => $x[1] <= $radiusKm)
            ->sortBy(fn ($x) => $x[1])
            ->first()[0] ?? null;
    }

    /** Daftar destinasi publik untuk pilihan lokasi pada form event (Mitra/Admin). FR-21 */
    public function daftarDestinasiWisata(): Collection
    {
        return Destinasi::publik()->orderBy('nama')->get(['id', 'nama', 'alamat', 'latitude', 'longitude', 'rating_rata', 'slug']);
    }

    private function koordinat($lat, $lng): array
    {
        if (is_object($lat)) {
            $lng = $lat->longitude ?? $lat->lng ?? null;
            $lat = $lat->latitude ?? $lat->lat ?? null;
        }
        if (! is_numeric($lat) || ! is_numeric($lng) || ((float) $lat == 0.0 && (float) $lng == 0.0)) {
            return [null, null];
        }

        return [(float) $lat, (float) $lng];
    }

    private function urutkan(Collection $rows, float $lat, float $lng, float $radiusKm, int $limit, callable $kartu): Collection
    {
        return $rows
            ->filter(fn ($r) => is_numeric($r->latitude) && is_numeric($r->longitude))
            ->map(fn ($r) => [$r, $this->hitungJarak($lat, $lng, (float) $r->latitude, (float) $r->longitude)])
            ->filter(fn ($x) => $x[1] <= $radiusKm)
            ->sortBy(fn ($x) => $x[1])
            ->take($limit)
            ->map(fn ($x) => $kartu($x[0], $x[1]))
            ->values();
    }
}
