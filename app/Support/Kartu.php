<?php

namespace App\Support;

use App\Models\Destinasi;
use App\Models\Event;
use App\Models\Usaha;
use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Normalisasi data Wisata, Kuliner, dan Event menjadi satu bentuk "kartu"
 * agar semua halaman memakai komponen kartu yang sama (partials/kartu.blade.php).
 */
class Kartu
{
    public static function wisata(Destinasi $d, ?float $jarak = null): array
    {
        $rating = (float) $d->rating_rata;

        return self::bentuk([
            'jenis' => 'wisata',
            'id' => $d->id,
            'judul' => $d->nama,
            'badge' => $d->kategori?->nama ?? 'Wisata',
            'lokasi' => Str::limit($d->alamat, 60),
            'desc' => Str::limit(strip_tags((string) $d->deskripsi), 110),
            'rating' => $rating > 0 ? $rating : null,
            'jumlah_ulasan' => (int) $d->jumlah_ulasan,
            'meta' => $d->harga_tiket ?: null,
            'foto' => $d->sampul_url,
            'url' => route('wisata.show', $d),
            'lat' => $d->latitude,
            'lng' => $d->longitude,
            'jarak_km' => $jarak,
        ]);
    }

    public static function kuliner(Usaha $u, ?float $jarak = null): array
    {
        $rating = (float) $u->rating_rata;

        return self::bentuk([
            'jenis' => 'kuliner',
            'id' => $u->id,
            'judul' => $u->nama,
            'badge' => $u->kecamatan ? 'Kec. ' . $u->kecamatan : ($u->kategori ?: 'Kuliner'),
            'lokasi' => Str::limit($u->alamat ?: ('Kec. ' . ($u->kecamatan ?: 'Kota Padang')), 60),
            'desc' => Str::limit(strip_tags((string) ($u->deskripsi ?: 'Usaha kuliner ' . strtolower($u->kategori ?: 'khas Minang') . ' di Kota Padang.')), 110),
            'rating' => $rating > 0 ? $rating : null,
            'jumlah_ulasan' => (int) $u->jumlah_ulasan,
            'meta' => $u->harga_range,
            'foto' => $u->foto_url,
            'url' => route('kuliner.show', $u->id),
            'lat' => $u->latitude,
            'lng' => $u->longitude,
            'jarak_km' => $jarak,
        ]);
    }

    public static function event(Event $e, ?float $jarak = null): array
    {
        $mulai = $e->start_date ? Carbon::parse($e->start_date) : null;
        $selesai = $e->end_date ? Carbon::parse($e->end_date) : $mulai;
        $tanggal = $mulai
            ? ($selesai && ! $selesai->isSameDay($mulai) ? $mulai->translatedFormat('d M') . ' – ' . $selesai->translatedFormat('d M Y') : $mulai->translatedFormat('d M Y'))
            : 'Segera';

        $hargaMin = $e->relationLoaded('ticketTypes') ? $e->ticketTypes->where('is_active', true)->min('price') : null;

        return self::bentuk([
            'jenis' => 'event',
            'id' => $e->id,
            'judul' => $e->title,
            'badge' => $e->status === 'ongoing' ? 'Sedang Berlangsung' : 'Agenda',
            'lokasi' => Str::limit($e->venue_name ?: ($e->location ?: ($e->address ?: 'Kota Padang')), 60),
            'desc' => Str::limit(strip_tags((string) ($e->tagline ?: $e->description)), 110),
            'rating' => null,
            'jumlah_ulasan' => 0,
            'meta' => $tanggal,
            'harga' => $hargaMin === null ? null : ((float) $hargaMin <= 0 ? 'Gratis' : 'Mulai Rp' . number_format((float) $hargaMin, 0, ',', '.')),
            'foto' => $e->gambar_url,
            'url' => route('event.show', $e->slug),
            'lat' => $e->latitude,
            'lng' => $e->longitude,
            'jarak_km' => $jarak,
        ]);
    }

    private static function bentuk(array $k): array
    {
        $k['icon'] = ['wisata' => 'landscape', 'kuliner' => 'restaurant', 'event' => 'confirmation_number'][$k['jenis']];
        $k['label'] = ['wisata' => 'Wisata', 'kuliner' => 'Kuliner', 'event' => 'Event'][$k['jenis']];
        // Kompatibilitas dengan tampilan lama (halaman detail event).
        $k['name'] = $k['judul'];
        $k['address'] = $k['lokasi'];
        $k['distance'] = $k['jarak_km'];
        $k['type'] = $k['jenis'];

        return $k;
    }
}
