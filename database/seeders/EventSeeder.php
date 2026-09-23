<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventTicketType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::create([
            'title'             => 'Festival Siti Nurbaya 2025',
            'slug'              => 'festival-siti-nurbaya-2025',
            'organizer_name'    => 'Dinas Pariwisata Kota Padang',
            'tagline'           => 'Merayakan Budaya & Keindahan Kota Tua',
            'description'       => 'Festival tahunan di kawasan Jembatan Siti Nurbaya dan Pantai Padang. Menampilkan pertunjukan budaya, kuliner, dan fireworks.',
            'venue_name'        => 'Kawasan Jembatan Siti Nurbaya & Pantai Padang',
            'address'           => 'Jl. Batang Arau, Padang Selatan, Kota Padang',
            'banner_url'        => '/images/events/festival-siti-nurbaya.jpg',
            'start_date'        => '2025-08-15',
            'end_date'          => '2025-08-17',
            'daily_start_time'  => '16:00:00',
            'daily_end_time'    => '22:00:00',
            'is_national_calendar' => true,
            'status'            => 'upcoming',
        ]);

        $ticketTypes = [
            [
                'name'        => 'Early Bird Pass',
                'price'       => 50000,
                'quota'       => 500,
                'sold_count'  => 120,
                'perks'       => 'Akses semua area + Totebag Tenun Silungkang',
                'gate_access' => 'Gate 1 - Sisi Utara',
            ],
            [
                'name'        => 'Regular Daily Pass',
                'price'       => 75000,
                'quota'       => 1000,
                'sold_count'  => 340,
                'perks'       => 'Akses semua area pertunjukan',
                'gate_access' => 'Gate 2 - Sisi Selatan',
            ],
            [
                'name'        => 'VIP Grand Cultural Pass',
                'price'       => 150000,
                'quota'       => 200,
                'sold_count'  => 45,
                'perks'       => 'Tribun VIP + Makan Rendang + Meet & Greet',
                'gate_access' => 'Gate VIP',
            ],
        ];

        foreach ($ticketTypes as $type) {
            EventTicketType::create(array_merge($type, [
                'event_id' => $event->id,
            ]));
        }

        // Event kedua (opsional)
        $event2 = Event::create([
            'title'             => 'Padang International Dragon Boat 2025',
            'slug'              => 'padang-international-dragon-boat-2025',
            'organizer_name'    => 'Pemkot Padang & KONI',
            'tagline'           => 'Balap Perahu Naga Internasional',
            'description'       => 'Kompetisi Dragon Boat tingkat internasional di Sungai Batang Arau.',
            'venue_name'        => 'Sungai Batang Arau',
            'address'           => 'Batang Arau, Padang Selatan',
            'banner_url'        => '/images/events/dragon-boat.jpg',
            'start_date'        => '2025-09-20',
            'end_date'          => '2025-09-22',
            'daily_start_time'  => '08:00:00',
            'daily_end_time'    => '17:00:00',
            'status'            => 'upcoming',
        ]);

        EventTicketType::create([
            'event_id'   => $event2->id,
            'name'       => 'Spectator Pass',
            'price'      => 25000,
            'quota'      => 2000,
            'sold_count' => 150,
            'perks'      => 'Akses area penonton',
            'gate_access'=> 'Gate Utama',
        ]);
    }
}
