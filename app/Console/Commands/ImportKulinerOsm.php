<?php

namespace App\Console\Commands;

use App\Models\Usaha;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class ImportKulinerOsm extends Command
{
    protected $signature = 'osm:import-kuliner';

    protected $description = 'Import data kuliner Kota Padang dari OpenStreetMap';

    public function handle(): int
    {
        $this->info('Mengambil wilayah Kota Padang...');

        try {
            // 1. Mencari batas administratif Kota Padang
            $geoResponse = Http::withHeaders([
                'User-Agent' => 'RuangPadang/1.0'
            ])->timeout(30)->get(
                'https://nominatim.openstreetmap.org/search',
                [
                    'q' => 'Padang, Sumatera Barat, Indonesia',
                    'format' => 'jsonv2',
                    'limit' => 10,
                ]
            );

            $geoResponse->throw();

            
$places = $geoResponse->json();

// Cari objek relation Kota Padang tanpa filter class/type
$place = collect($places)->first(function ($item) {
    return strtolower($item['osm_type'] ?? '') === 'relation'
        && str_contains(
            strtolower($item['display_name'] ?? ''),
            'padang'
        );
});

if (!$place) {
    $this->error('Wilayah Kota Padang tidak ditemukan.');

    $this->line('Hasil pencarian Nominatim:');

    foreach ($places as $item) {
        $this->line(
            ($item['display_name'] ?? 'Tanpa nama')
            . ' | '
            . ($item['osm_type'] ?? '-')
            . ' | '
            . ($item['osm_id'] ?? '-')
        );
    }

    return self::FAILURE;
}

// Konversi ID relation menjadi area ID Overpass
$areaId = 3600000000 + (int) $place['osm_id'];

$this->info('Wilayah ditemukan: ' . $place['display_name']);


            // 2. Query OpenStreetMap
            $query = <<<QL
[out:json][timeout:120];
area($areaId)->.searchArea;
(
  nwr["amenity"~"^(restaurant|fast_food|cafe|food_court)$"]["name"](area.searchArea);
);
out center tags;
QL;

            // 3. Mengirim permintaan ke Overpass API
            $response = Http::asForm()
                ->withHeaders([
                    'User-Agent' => 'RuangPadang/1.0'
                ])
                ->timeout(150)
                ->post(
                    'https://overpass-api.de/api/interpreter',
                    ['data' => $query]
                );

            $response->throw();

            $elements = $response->json('elements', []);

            if (empty($elements)) {
                $this->warn('Tidak ada data kuliner ditemukan.');
                return self::SUCCESS;
            }

            $berhasil = 0;
            $dilewati = 0;

            // 4. Memproses setiap data kuliner
            foreach ($elements as $element) {
                try {
                    $tags = $element['tags'] ?? [];

                    $nama = trim($tags['name'] ?? '');

                    if ($nama === '') {
                        $dilewati++;
                        continue;
                    }

                    $type = $element['type'] ?? null;
                    $osmId = $element['id'] ?? null;

                    if (!$type || !$osmId) {
                        $dilewati++;
                        continue;
                    }

                    // Koordinat node atau way/relation
                    $latitude = $element['lat']
                        ?? $element['center']['lat']
                        ?? null;

                    $longitude = $element['lon']
                        ?? $element['center']['lon']
                        ?? null;

                    // Kategori kuliner
                    $kategori = match ($tags['amenity'] ?? '') {
                        'restaurant' => 'Restoran',
                        'fast_food' => 'Fast Food',
                        'cafe' => 'Cafe',
                        'food_court' => 'Food Court',
                        default => 'Kuliner',
                    };

                    // Mengambil alamat
                    $alamat = $tags['addr:full']
                        ?? trim(implode(' ', array_filter([
                            $tags['addr:street'] ?? null,
                            $tags['addr:housenumber'] ?? null,
                        ])));

                    if ($alamat === '') {
                        $alamat = null;
                    }

                    // Mengambil kecamatan jika tersedia
                    $kecamatan = $tags['addr:subdistrict']
                        ?? $tags['addr:district']
                        ?? $tags['addr:city_district']
                        ?? null;

                    // Mengambil telepon dan website
                    $telepon = $tags['contact:phone']
                        ?? $tags['phone']
                        ?? null;

                    $website = $tags['contact:website']
                        ?? $tags['website']
                        ?? null;

                    // Slug unik berdasarkan identitas OSM
                    $slug = Str::slug($nama)
                        . '-' . $type
                        . '-' . $osmId;

                    // 5. Menyimpan atau memperbarui database
                    Usaha::updateOrCreate(
                        [
                            'osm_type' => $type,
                            'osm_id' => $osmId,
                        ],
                        [
                            'nama' => $nama,
                            'slug' => $slug,
                            'kategori' => $kategori,
                            'alamat' => $alamat,
                            'kecamatan' => $kecamatan,
                            'latitude' => $latitude,
                            'longitude' => $longitude,
                            'telepon' => $telepon,
                            'website' => $website,
                        ]
                    );

                    $berhasil++;

                } catch (Throwable $e) {
                    $dilewati++;

                    $this->warn(
                        'Data dilewati: ' . $e->getMessage()
                    );
                }
            }

            $this->newLine();

            $this->info('IMPORT SELESAI!');
            $this->info("Data berhasil diproses: {$berhasil}");
            $this->info("Data dilewati: {$dilewati}");

            return self::SUCCESS;

        } catch (Throwable $e) {
            $this->error('Import gagal: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
