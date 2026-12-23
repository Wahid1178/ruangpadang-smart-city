<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\Event;
use App\Models\MakananKhas;
use App\Models\Menu;
use App\Models\Usaha;
use App\Models\UlasanWisata;
use App\Models\User;
use App\Services\GeoService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Menyelaraskan isi Modul Kuliner & Event dengan laporan:
 *  - Katalog makanan khas Minang, usaha kuliner terverifikasi + menu + harga + foto (laporan Bulan Derby)
 *  - Event budaya yang tertaut ke destinasi wisata (laporan Clarissa, event.destinasi_id)
 *  - Ulasan kuliner di tabel bersama `ulasan` + rating rata-rata
 * Aman dijalankan berulang (idempoten).
 */
class ModulTerpaduSeeder extends Seeder
{
    private array $pemilik = [];

    public function run(): void
    {
        mt_srand(2026);
        $data = require __DIR__ . '/data/ruangpadang.php';

        $makanan = $this->seedMakananKhas($data['makanan']);
        $this->seedPemilik();
        $usaha = $this->seedUsaha($data['usaha'], $makanan);
        $this->rapikanUsahaLama();
        $this->seedUlasanKuliner($usaha, $data['komentar']);
        $events = $this->seedEvent($data['event']);
        $this->tautkanEvent($events, $usaha);

        $this->command?->info('✓ Modul Kuliner: ' . count($makanan) . ' makanan khas, ' . count($usaha) . ' usaha kurasi.');
        $this->command?->info('✓ Modul Event: ' . count($events) . ' event budaya tertaut ke destinasi.');
    }

    private function img(string $prefix, string $nama): ?string
    {
        $path = 'images/seed/' . $prefix . '-' . Str::slug($nama) . '.jpg';

        return is_file(public_path($path)) ? $path : null;
    }

    private function seedMakananKhas(array $rows): array
    {
        $hasil = [];
        foreach ($rows as [$nama, $asal, $jenis, $desk]) {
            $hasil[$nama] = MakananKhas::updateOrCreate(['slug' => Str::slug($nama)], [
                'nama' => $nama,
                'asal_daerah' => $asal,
                'deskripsi' => $desk,
                'gambar' => $this->img('makanan', $nama),
            ]);
        }

        return $hasil;
    }

    private function seedPemilik(): void
    {
        $akun = [
            'pemilik' => ['Pemilik Kuliner Padang', 'pemilik@ruangpadang.test'],
            'pemilik2' => ['Uni Rini (Pemilik Usaha)', 'pemilik2@ruangpadang.test'],
            'pemilik3' => ['Ajo Sati (Pemilik Usaha)', 'pemilik3@ruangpadang.test'],
        ];
        foreach ($akun as $key => [$nama, $email]) {
            $u = User::firstOrNew(['email' => $email]);
            if (! $u->exists) {
                $u->name = $nama;
                $u->password = Hash::make('password');
                $u->email_verified_at = now();
            }
            $u->role = 'pemilik';
            $u->is_active = true;
            $u->save();
            $this->pemilik[$key] = $u;
        }
    }

    private function seedUsaha(array $rows, array $makanan): array
    {
        $admin = User::where('role', 'admin')->first();
        $kategori = ['minum' => 'Kedai Minuman', 'kue' => 'Kudapan', 'keripik' => 'Oleh-oleh', 'ikan' => 'Seafood', 'sate' => 'Sate'];
        $hasil = [];

        foreach ($rows as [$nama, $pemilik, $kec, $alamat, $lat, $lng, $jam, $kontak, $jenis, $status, $catatan, $desk, $menus]) {
            $usaha = Usaha::updateOrCreate(['slug' => Str::slug($nama)], [
                'user_id' => $this->pemilik[$pemilik]->id ?? null,
                'nama' => $nama,
                'kategori' => $kategori[$jenis] ?? 'Rumah Makan',
                'alamat' => $alamat . ', Kec. ' . $kec . ', Kota Padang',
                'kecamatan' => $kec,
                'deskripsi' => $desk,
                'jam_operasional' => $jam !== '-' ? $jam : null,
                'telepon' => $kontak !== '-' ? $kontak : null,
                'foto' => $this->img('usaha', $nama),
                'latitude' => $lat,
                'longitude' => $lng,
                'status_verifikasi' => $status,
                'catatan_verifikasi' => $catatan,
                'diverifikasi_oleh' => $status !== 'menunggu' ? $admin?->id : null,
                'diverifikasi_pada' => $status !== 'menunggu' ? now()->subDays(mt_rand(3, 40)) : null,
            ]);

            foreach ($menus as [$mNama, $harga, $mk, $mDesk]) {
                Menu::updateOrCreate(['usaha_id' => $usaha->id, 'nama' => $mNama], [
                    'harga' => $harga,
                    'makanan_khas_id' => $mk ? ($makanan[$mk]->id ?? null) : null,
                    'deskripsi' => $mDesk,
                    'foto' => $this->img('menu', $mNama),
                    'tersedia' => true,
                    'status' => 'disetujui',
                ]);
            }

            $hasil[$nama] = $usaha;
        }

        return $hasil;
    }

    /** Data usaha impor OSM: lengkapi kecamatan & rapikan huruf kapital agar filter kecamatan berfungsi. */
    private function rapikanUsahaLama(): void
    {
        Usaha::whereNull('kecamatan')->orWhere('kecamatan', '')->orWhereNotIn('kecamatan', Usaha::KECAMATAN)->get()
            ->each(function (Usaha $u) {
                $kec = collect(Usaha::KECAMATAN)->first(fn ($k) => strcasecmp($k, (string) $u->kecamatan) === 0)
                    ?? Usaha::tebakKecamatan($u->latitude, $u->longitude);
                if ($kec) {
                    $u->forceFill(['kecamatan' => $kec])->saveQuietly();
                }
            });
    }

    private function seedUlasanKuliner(array $usaha, array $komentar): void
    {
        $idKurasi = collect($usaha)->pluck('id');
        // Ulasan kuliner contoh lama menunjuk ke id usaha yang tidak sesuai — dibuat ulang.
        UlasanWisata::where('jenis', 'kuliner')->whereNotIn('referensi_id', $idKurasi)->delete();

        $orang = User::where('role', 'wisatawan')->where('is_active', true)->get();
        foreach ($usaha as $u) {
            if ($u->status_verifikasi !== 'disetujui') {
                continue;
            }
            foreach ($orang->shuffle()->take(mt_rand(3, min(9, $orang->count()))) as $p) {
                $rating = [5, 5, 5, 4, 4, 4, 3, 5, 4, 2][mt_rand(0, 9)];
                $teks = $komentar[$rating][array_rand($komentar[$rating])];
                $ul = UlasanWisata::firstOrCreate(
                    ['jenis' => 'kuliner', 'referensi_id' => $u->id, 'user_id' => $p->id],
                    ['nama' => $p->name, 'rating' => $rating, 'komentar' => $teks, 'status' => 'tampil']
                );
                if ($ul->wasRecentlyCreated) {
                    $t = now()->subDays(mt_rand(1, 150));
                    $ul->forceFill(['created_at' => $t, 'updated_at' => $t])->saveQuietly();
                }
            }
        }

        Usaha::all()->each->hitungUlangRating();
    }

    private function seedEvent(array $rows): array
    {
        $hasil = [];
        foreach ($rows as [$nama, $kat, $penyedia, $wisata, $lokasi, $lat, $lng, $offset, $jam, $durasi, $harga, $kuota, $status, $catatan, $desk]) {
            if (! in_array($status, ['terbit', 'selesai'], true)) {
                continue; // event menunggu/draft/ditolak dikelola lewat alur verifikasi mitra
            }
            $dest = $wisata ? Destinasi::where('nama', $wisata)->first() : null;
            $mulai = now()->startOfDay()->addDays($offset);
            [$h, $m] = explode(':', $jam);
            $akhirJam = sprintf('%02d:%s', min(23, (int) $h + $durasi), $m);

            $e = Event::where('slug', Str::slug($nama))->first() ?? new Event(['slug' => Str::slug($nama)]);
            $e->fill([
                'title' => $nama,
                'organizer_name' => 'Dinas Pariwisata Kota Padang',
                'tagline' => $kat . ' · ' . Str::limit(strtok($desk, "\n"), 80),
                'description' => $desk,
                'venue_name' => $lokasi,
                'address' => $dest?->alamat ?? $lokasi,
                'location' => $lokasi,
                'latitude' => $lat ?? $dest?->latitude,
                'longitude' => $lng ?? $dest?->longitude,
                'banner_url' => $this->img('event', $nama) ?? '',
                'start_date' => $mulai->toDateString(),
                'end_date' => $mulai->toDateString(),
                'daily_start_time' => $jam . ':00',
                'daily_end_time' => $akhirJam . ':00',
                'is_national_calendar' => false,
                'status' => $status === 'selesai' ? 'completed' : 'upcoming',
                'ticket_types' => [['name' => $harga > 0 ? 'Reguler' : 'Gratis (Registrasi)', 'price' => $harga, 'quota' => $kuota, 'description' => 'Tiket masuk ' . $nama]],
            ]);
            $e->destinasi_id = $dest?->id;
            $e->save();
            $hasil[$nama] = $e;
        }

        return $hasil;
    }

    /** Tautkan setiap event ke destinasi terdekat (≤ 500 m) & usaha kuliner terdekat sebagai mitra event. */
    private function tautkanEvent(array $events, array $usaha): void
    {
        $geo = app(GeoService::class);
        Event::whereNull('destinasi_id')->whereNotNull('latitude')->get()->each(function (Event $e) use ($geo) {
            if ($d = $geo->destinasiTerdekat((float) $e->latitude, (float) $e->longitude, 0.5)) {
                DB::table('events')->where('id', $e->id)->update(['destinasi_id' => $d->id]);
            }
        });

        // Banner berupa tautan halaman pencarian Google bukan gambar — kosongkan agar memakai foto cadangan.
        DB::table('events')->where('banner_url', 'like', '%google.com/imgres%')->update(['banner_url' => '']);

        foreach ($events as $e) {
            if (! $e->latitude) {
                continue;
            }
            $dekat = $geo->kulinerTerdekat((float) $e->latitude, (float) $e->longitude, 1.5, 3);
            $ids = $dekat->pluck('id')->filter(fn ($id) => collect($usaha)->pluck('id')->contains($id));
            if ($ids->isNotEmpty()) {
                $e->usahas()->syncWithoutDetaching($ids->all());
            }
        }
    }
}
