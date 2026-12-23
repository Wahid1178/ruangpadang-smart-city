<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PadangDummySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // =====================================================================
        // 1. 10 DATA DUMMY EVENT WISATA KOTA PADANG
        // =====================================================================
        $wisataEvents = [
            [
                'title'                => 'Festival Pesona Pantai Padang',
                'slug'                 => 'festival-pesona-pantai-padang',
                'tagline'              => 'Senja, ombak, dan pertunjukan seni pesisir Samudra Hindia',
                'description'          => 'Perayaan wisata bahari tahunan di kawasan Pantai Padang dengan pertunjukan musik Minang, bazar kerajinan lokal, dan lomba selancar.',
                'organizer_name'       => 'Dinas Pariwisata Kota Padang',
                'venue_name'           => 'Pantai Padang (Taplau)',
                'address'              => 'Jl. Samudera, Purus, Kec. Padang Barat, Kota Padang',
                'latitude'             => -0.935120,
                'longitude'            => 100.354890,
                'start_date'           => $now->copy()->addDays(2)->toDateString(),
                'end_date'             => $now->copy()->addDays(4)->toDateString(),
                'daily_start_time'     => '09:00:00',
                'daily_end_time'       => '21:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => true,
                'ticket_price'         => 25000,
                'ticket_quota'         => 500,
            ],
            [
                'title'                => 'Jelajah Sejarah Kota Tua Muaro',
                'slug'                 => 'jelajah-sejarah-kota-tua-muaro',
                'tagline'              => 'Menyusuri jejak heritage dan bangunan klasik di tepi Batang Arau',
                'description'          => 'Tur jalan kaki berpemandu menyusuri kawasan Kota Tua Pondok dan Pelabuhan Muaro dengan kisah sejarah maritim Kota Padang.',
                'organizer_name'       => 'Komunitas Heritage Padang',
                'venue_name'           => 'Kawasan Kota Tua & Batang Arau',
                'address'              => 'Jl. Batang Arau, Kec. Padang Selatan, Kota Padang',
                'latitude'             => -0.961450,
                'longitude'            => 100.358720,
                'start_date'           => $now->copy()->addDays(3)->toDateString(),
                'end_date'             => $now->copy()->addDays(3)->toDateString(),
                'daily_start_time'     => '08:00:00',
                'daily_end_time'       => '12:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => false,
                'ticket_price'         => 35000,
                'ticket_quota'         => 120,
            ],
            [
                'title'                => 'Sunset Trekking Gunung Padang',
                'slug'                 => 'sunset-trekking-gunung-padang',
                'tagline'              => 'Menikmati panorama muara dan laut lepas dari puncak Siti Nurbaya',
                'description'          => 'Wisata alam sore hari menuju puncak Gunung Padang disertai kisah legenda Siti Nurbaya dan pertunjukan saluang.',
                'organizer_name'       => 'Pokdarwis Gunung Padang',
                'venue_name'           => 'Taman Wisata Gunung Padang',
                'address'              => 'Jl. Bukit Nobita, Bukit Gado-Gado, Kec. Padang Selatan',
                'latitude'             => -0.967840,
                'longitude'            => 100.354110,
                'start_date'           => $now->copy()->addDays(5)->toDateString(),
                'end_date'             => $now->copy()->addDays(5)->toDateString(),
                'daily_start_time'     => '15:30:00',
                'daily_end_time'       => '19:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => false,
                'ticket_price'         => 20000,
                'ticket_quota'         => 200,
            ],
            [
                'title'                => 'Pekan Budaya & Tari Pasambahan',
                'slug'                 => 'pekan-budaya-tari-pasambahan',
                'tagline'              => 'Pentas seni tradisi Minangkabau dan pameran tenun songket',
                'description'          => 'Pameran budaya daerah yang menampilkan Tari Pasambahan, Randai, serta workshop membatik dan menenun songket Pandai Sikek.',
                'organizer_name'       => 'Sanggar Seni Ranah Minang',
                'venue_name'           => 'Taman Budaya Sumatera Barat',
                'address'              => 'Jl. Jenderal Sudirman No. 25, Kec. Padang Timur',
                'latitude'             => -0.938910,
                'longitude'            => 100.363540,
                'start_date'           => $now->copy()->addDays(6)->toDateString(),
                'end_date'             => $now->copy()->addDays(8)->toDateString(),
                'daily_start_time'     => '10:00:00',
                'daily_end_time'       => '20:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => true,
                'ticket_price'         => 0,
                'ticket_quota'         => 300,
            ],
            [
                'title'                => 'Padang Eco Park & Forest Walk',
                'slug'                 => 'padang-eco-park-forest-walk',
                'tagline'              => 'Eksplorasi udara sejuk dan hutan kota di kaki Bukit Lampu',
                'description'          => 'Kegiatan wisata alam dan edukasi lingkungan dengan jalur jalan kaki di tengah pepohonan rindang dan spot foto keluarga.',
                'organizer_name'       => 'Komunitas Hijau Padang',
                'venue_name'           => 'Hutan Wisata Lubuk Minturun',
                'address'              => 'Lubuk Minturun, Kec. Koto Tangah, Kota Padang',
                'latitude'             => -0.878420,
                'longitude'            => 100.415630,
                'start_date'           => $now->copy()->addDays(7)->toDateString(),
                'end_date'             => $now->copy()->addDays(7)->toDateString(),
                'daily_start_time'     => '07:30:00',
                'daily_end_time'       => '15:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => false,
                'ticket_price'         => 15000,
                'ticket_quota'         => 250,
            ],
            [
                'title'                => 'Island Hopping Pulau Pisang Kecil',
                'slug'                 => 'island-hopping-pulau-pisang-kecil',
                'tagline'              => 'Snorkeling air jernih dan wisata pulau eksotis lepas pantai Padang',
                'description'          => 'Paket wisata bahari menuju Pulau Pisang Kecil dengan fasilitas perahu kayu tradisional, snorkeling, dan pantai pasir putih.',
                'organizer_name'       => 'Bahari Padang Adventure',
                'venue_name'           => 'Dermaga Muaro & Pulau Pisang Kecil',
                'address'              => 'Jl. Batang Arau, Kec. Padang Selatan, Kota Padang',
                'latitude'             => -0.964210,
                'longitude'            => 100.342180,
                'start_date'           => $now->copy()->addDays(8)->toDateString(),
                'end_date'             => $now->copy()->addDays(10)->toDateString(),
                'daily_start_time'     => '08:00:00',
                'daily_end_time'       => '16:30:00',
                'status'               => 'upcoming',
                'is_national_calendar' => false,
                'ticket_price'         => 125000,
                'ticket_quota'         => 80,
            ],
            [
                'title'                => 'Lomba Layang-Layang Hias Purus',
                'slug'                 => 'lomba-layang-layang-hias-purus',
                'tagline'              => 'Langit pesisir penuh warna dengan kreasi layang-layang raksasa',
                'description'          => 'Festival udara terbuka di kawasan pesisir Purus yang menghadirkan puluhan peserta layang-layang hias dan hiburan rakyat.',
                'organizer_name'       => 'Karang Taruna Purus',
                'venue_name'           => 'Lapangan Hijau Purus',
                'address'              => 'Jl. Hang Tuah, Purus, Kec. Padang Barat, Kota Padang',
                'latitude'             => -0.927840,
                'longitude'            => 100.353420,
                'start_date'           => $now->copy()->addDays(9)->toDateString(),
                'end_date'             => $now->copy()->addDays(9)->toDateString(),
                'daily_start_time'     => '13:00:00',
                'daily_end_time'       => '18:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => false,
                'ticket_price'         => 0,
                'ticket_quota'         => 400,
            ],
            [
                'title'                => 'Art & Craft Expo Museum Adityawarman',
                'slug'                 => 'art-craft-expo-museum-adityawarman',
                'tagline'              => 'Pameran kriya, rumah gadang ikonik, dan lokakarya seni rupa',
                'description'          => 'Pameran seni kriya kontemporer dan tradisional di pelataran Museum Negeri Adityawarman dengan bazar UMKM kreatif.',
                'organizer_name'       => 'Museum Adityawarman Padang',
                'venue_name'           => 'Museum Adityawarman',
                'address'              => 'Jl. Diponegoro No. 10, Belakang Tangsi, Kec. Padang Barat',
                'latitude'             => -0.941280,
                'longitude'            => 100.358910,
                'start_date'           => $now->copy()->addDays(11)->toDateString(),
                'end_date'             => $now->copy()->addDays(13)->toDateString(),
                'daily_start_time'     => '09:00:00',
                'daily_end_time'       => '17:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => true,
                'ticket_price'         => 15000,
                'ticket_quota'         => 350,
            ],
            [
                'title'                => 'Morning Run & Car Free Day Imam Bonjol',
                'slug'                 => 'morning-run-car-free-day-imam-bonjol',
                'tagline'              => 'Lari pagi sehat dan festival komunitas di jantung Kota Padang',
                'description'          => 'Fun run 5K dan senam pagi bersama di kawasan pusat kota dengan cek kesehatan gratis serta stan UMKM lokal.',
                'organizer_name'       => 'Padang Runner Club',
                'venue_name'           => 'Kawasan Jl. Imam Bonjol & Lapangan Imam Bonjol',
                'address'              => 'Jl. Imam Bonjol, Kec. Padang Barat, Kota Padang',
                'latitude'             => -0.946730,
                'longitude'            => 100.361240,
                'start_date'           => $now->copy()->addDays(12)->toDateString(),
                'end_date'             => $now->copy()->addDays(12)->toDateString(),
                'daily_start_time'     => '06:00:00',
                'daily_end_time'       => '10:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => false,
                'ticket_price'         => 50000,
                'ticket_quota'         => 300,
            ],
            [
                'title'                => 'Festival Lampu & Malam Kreatif Air Manis',
                'slug'                 => 'festival-lampu-malam-kreatif-air-manis',
                'tagline'              => 'Wisata malam pesisir selatan dengan instalasi cahaya dan musik akustik',
                'description'          => 'Agenda wisata malam di kawasan Air Manis yang menampilkan instalasi lampu estetik, pertunjukan akustik, dan spot kuliner.',
                'organizer_name'       => 'Pokdarwis Air Manis',
                'venue_name'           => 'Kawasan Wisata Pantai Air Manis',
                'address'              => 'Jl. Air Manis, Kec. Padang Selatan, Kota Padang',
                'latitude'             => -0.985420,
                'longitude'            => 100.347890,
                'start_date'           => $now->copy()->addDays(14)->toDateString(),
                'end_date'             => $now->copy()->addDays(16)->toDateString(),
                'daily_start_time'     => '16:00:00',
                'daily_end_time'       => '22:00:00',
                'status'               => 'upcoming',
                'is_national_calendar' => false,
                'ticket_price'         => 20000,
                'ticket_quota'         => 250,
            ],
        ];

        if (Schema::hasTable('events')) {
            $eventColumns = Schema::getColumnListing('events');
            $hasTicketTypes = Schema::hasTable('event_ticket_types');
            $ticketColumns = $hasTicketTypes ? Schema::getColumnListing('event_ticket_types') : [];

            foreach ($wisataEvents as $ev) {
                $candidate = [
                    'title'                => $ev['title'],
                    'slug'                 => $ev['slug'],
                    'tagline'              => $ev['tagline'],
                    'description'          => $ev['description'],
                    'organizer_name'       => $ev['organizer_name'],
                    'venue_name'           => $ev['venue_name'],
                    'address'              => $ev['address'],
                    'latitude'             => $ev['latitude'],
                    'longitude'            => $ev['longitude'],
                    'banner_url'           => '',
                    'start_date'           => $ev['start_date'],
                    'end_date'             => $ev['end_date'],
                    'daily_start_time'     => $ev['daily_start_time'],
                    'daily_end_time'       => $ev['daily_end_time'],
                    'status'               => $ev['status'],
                    'is_national_calendar' => $ev['is_national_calendar'],
                ];

                $row = array_intersect_key($candidate, array_flip($eventColumns));

                $existing = DB::table('events')->where('slug', $ev['slug'])->first();

                if ($existing) {
                    if (in_array('updated_at', $eventColumns)) {
                        $row['updated_at'] = $now;
                    }
                    DB::table('events')->where('id', $existing->id)->update($row);
                    $eventId = $existing->id;
                } else {
                    if (in_array('created_at', $eventColumns)) {
                        $row['created_at'] = $now;
                    }
                    if (in_array('updated_at', $eventColumns)) {
                        $row['updated_at'] = $now;
                    }
                    $eventId = DB::table('events')->insertGetId($row);
                }

                // Buat tipe tiket default agar langsung bisa diuji di checkout
                if ($hasTicketTypes && $eventId) {
                    $alreadyTicket = DB::table('event_ticket_types')
                        ->where('event_id', $eventId)
                        ->where('name', 'Tiket Masuk Reguler')
                        ->first();

                    $ticketCandidate = [
                        'event_id'   => $eventId,
                        'name'       => 'Tiket Masuk Reguler',
                        'price'      => $ev['ticket_price'],
                        'quota'      => $ev['ticket_quota'],
                        'sold_count' => 0,
                        'is_active'  => true,
                    ];

                    $ticketRow = array_intersect_key($ticketCandidate, array_flip($ticketColumns));

                    if (! $alreadyTicket) {
                        if (in_array('created_at', $ticketColumns)) {
                            $ticketRow['created_at'] = $now;
                        }
                        if (in_array('updated_at', $ticketColumns)) {
                            $ticketRow['updated_at'] = $now;
                        }
                        DB::table('event_ticket_types')->insert($ticketRow);
                    }
                }
            }
        }

        // =====================================================================
        // 2. 10 DATA DUMMY KULINER KHAS KOTA PADANG
        // =====================================================================
        $kulinerItems = [
            [
                'name'        => 'Lontong Pical Uni Ros',
                'category'    => 'Sarapan & Lontong',
                'price_range' => 'Rp 12.000 - Rp 20.000',
                'address'     => 'Jl. Pondok No. 88, Kec. Padang Barat, Kota Padang',
                'latitude'    => -0.955410,
                'longitude'   => 100.357820,
                'description' => 'Lontong pical khas Padang dengan siraman kuah kacang gurih, mie kuning, kerupuk merah, dan gulai tauco.',
            ],
            [
                'name'        => 'Sate Padang Ajo Ramon',
                'category'    => 'Sate & Bakar',
                'price_range' => 'Rp 22.000 - Rp 35.000',
                'address'     => 'Jl. Bundo Kanduang No. 15, Kec. Padang Barat, Kota Padang',
                'latitude'    => -0.952130,
                'longitude'   => 100.359640,
                'description' => 'Sate daging sapi dengan kuah kental berbumbu rempah khas Padang yang kaya rasa dan beraroma kuat.',
            ],
            [
                'name'        => 'Katupek Pitalah Taplau',
                'category'    => 'Sarapan & Lontong',
                'price_range' => 'Rp 15.000 - Rp 25.000',
                'address'     => 'Jl. Samudera, Purus, Kec. Padang Barat, Kota Padang',
                'latitude'    => -0.934280,
                'longitude'   => 100.354650,
                'description' => 'Ketupat daun rambai disiram kuah gulai pitalah yang gurih dengan tambahan gulai cubadak dan pical.',
            ],
            [
                'name'        => 'Es Durian Ganti Nan Lamo',
                'category'    => 'Minuman & Dessert',
                'price_range' => 'Rp 18.000 - Rp 30.000',
                'address'     => 'Jl. Hiligoo No. 42, Kec. Padang Barat, Kota Padang',
                'latitude'    => -0.956890,
                'longitude'   => 100.360120,
                'description' => 'Es serut segar dengan daging durian pilihan, ketan hitam, kacang merah, dan susu kental manis.',
            ],
            [
                'name'        => 'Gulai Kepala Ikan Karang Muaro',
                'category'    => 'Seafood & Gulai',
                'price_range' => 'Rp 45.000 - Rp 120.000',
                'address'     => 'Jl. Batang Arau, Kec. Padang Selatan, Kota Padang',
                'latitude'    => -0.962740,
                'longitude'   => 100.357910,
                'description' => 'Kepala ikan karang segar dimasak dalam kuah santan kental berbumbu asam padeh dan rempah Minang.',
            ],
            [
                'name'        => 'Martabak Kubang Tigaberadik',
                'category'    => 'Jajanan & Malam',
                'price_range' => 'Rp 20.000 - Rp 45.000',
                'address'     => 'Jl. Damar No. 61, Kec. Padang Timur, Kota Padang',
                'latitude'    => -0.944520,
                'longitude'   => 100.365180,
                'description' => 'Martabak telur tebal khas Kubang dengan daging cincang berbumbu dan kuah cuka bawang merah segar.',
            ],
            [
                'name'        => 'Sala Lauak & Gorengan Pantai',
                'category'    => 'Jajanan & Gorengan',
                'price_range' => 'Rp 1.500 - Rp 15.000',
                'address'     => 'Kawasan Pantai Padang, Kec. Padang Barat, Kota Padang',
                'latitude'    => -0.931560,
                'longitude'   => 100.354120,
                'description' => 'Bola-bola tepung beras berisi ikan asin gurih yang digoreng hangat, cocok disantap di tepi pantai.',
            ],
            [
                'name'        => 'Lamang Tapai & Pical Pondok',
                'category'    => 'Kue & Tradisional',
                'price_range' => 'Rp 12.000 - Rp 22.000',
                'address'     => 'Jl. Pondok No. 112, Kec. Padang Barat, Kota Padang',
                'latitude'    => -0.958120,
                'longitude'   => 100.356980,
                'description' => 'Lamang ketan lembut berpadu dengan tapai ketan hitam manis-asam yang autentik dan menyegarkan.',
            ],
            [
                'name'        => 'Soto Padang H. St. Mangkuto',
                'category'    => 'Kuah & Berkuah',
                'price_range' => 'Rp 20.000 - Rp 32.000',
                'address'     => 'Jl. Olo Ladang No. 29, Kec. Padang Barat, Kota Padang',
                'latitude'    => -0.948920,
                'longitude'   => 100.356430,
                'description' => 'Soto bening kaya rempah dengan irisan dendeng paru garing, perkedel kentang, dan bihun.',
            ],
            [
                'name'        => 'Kopi Susu & Kue Talam Sawahan',
                'category'    => 'Kopi & Camilan',
                'price_range' => 'Rp 10.000 - Rp 25.000',
                'address'     => 'Jl. Sawahan No. 54, Kec. Padang Timur, Kota Padang',
                'latitude'    => -0.941870,
                'longitude'   => 100.369450,
                'description' => 'Kopi seduhan khas Padang yang nikmat dipadukan dengan aneka kue basah tradisional seperti talam dan lapek bugi.',
            ],
        ];

        // Cari nama tabel kuliner yang tersedia di database
        $kulinerTable = null;
        foreach (['kuliners', 'culinaries', 'kuliner', 'foods', 'food_places', 'UMKM'] as $candidateTable) {
            if (Schema::hasTable($candidateTable)) {
                $kulinerTable = $candidateTable;
                break;
            }
        }

        if ($kulinerTable) {
            $columns = Schema::getColumnListing($kulinerTable);

            foreach ($kulinerItems as $item) {
                $slug = Str::slug($item['name']);

                $candidate = [
                    'name'         => $item['name'],
                    'title'        => $item['name'],
                    'nama'         => $item['name'],
                    'slug'         => $slug,
                    'category'     => $item['category'],
                    'kategori'     => $item['category'],
                    'price_range'  => $item['price_range'],
                    'harga'        => $item['price_range'],
                    'address'      => $item['address'],
                    'location'     => $item['address'],
                    'alamat'       => $item['address'],
                    'latitude'     => $item['latitude'],
                    'longitude'    => $item['longitude'],
                    'description'  => $item['description'],
                    'deskripsi'    => $item['description'],
                    'status'       => 'active',
                    'is_published' => true,
                ];

                $row = array_intersect_key($candidate, array_flip($columns));

                // Cek duplikasi berdasarkan name / title / nama / slug
                $query = DB::table($kulinerTable);
                if (in_array('slug', $columns)) {
                    $existing = (clone $query)->where('slug', $slug)->first();
                } elseif (in_array('name', $columns)) {
                    $existing = (clone $query)->where('name', $item['name'])->first();
                } elseif (in_array('title', $columns)) {
                    $existing = (clone $query)->where('title', $item['name'])->first();
                } elseif (in_array('nama', $columns)) {
                    $existing = (clone $query)->where('nama', $item['name'])->first();
                } else {
                    $existing = null;
                }

                if ($existing) {
                    if (in_array('updated_at', $columns)) {
                        $row['updated_at'] = $now;
                    }
                    DB::table($kulinerTable)->where('id', $existing->id)->update($row);
                } else {
                    if (in_array('created_at', $columns)) {
                        $row['created_at'] = $now;
                    }
                    if (in_array('updated_at', $columns)) {
                        $row['updated_at'] = $now;
                    }
                    DB::table($kulinerTable)->insert($row);
                }
            }
        }
    }
}
