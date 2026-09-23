<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DestinasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Pantai Air Manis & Batu Malin Kundang',
                'slug' => 'pantai-air-manis',
                'kategori' => 'Wisata Budaya & Bahari',
                'lokasi' => 'Jl. Pantai Air Manis, Teluk Kabung Utara, Padang Selatan',
                'kecamatan' => 'Padang Selatan',
                'deskripsi' => 'Legenda terkenal batu Malin Kundang di tepi pantai berpasir landai, dengan latar pemandangan Pulau Pisang Gadang dan aktivitas ATV seru.',
                'deskripsi_singkat' => 'Legenda terkenal batu Malin Kundang di tepi pantai berpasir landai.',
                'gambar' => null,
                'rating' => 4.7,
                'jumlah_ulasan' => 1840,
                'jam_buka' => '06:00',
                'jam_tutup' => '18:30',
                'harga_tiket' => 10000,
                'is_gratis' => false,
                'fasilitas' => json_encode(['Parkir Luas', 'Musholla', 'Rental ATV', 'Toilet', 'Warung']),
                'status' => 'aktif',
            ],
            [
                'nama' => 'Jembatan Siti Nurbaya & Kawasan Batang Arau',
                'slug' => 'jembatan-siti-nurbaya',
                'kategori' => 'Landmark & Romantisme',
                'lokasi' => 'Padang Barat',
                'kecamatan' => 'Padang Barat',
                'deskripsi' => 'Jembatan megah dengan tata lampu estetis di malam hari, deretan penjaja jagung bakar khas & pisang bakar saus durian tepi sungai.',
                'deskripsi_singkat' => 'Jembatan megah dengan tata lampu estetis di malam hari.',
                'gambar' => null,
                'rating' => 4.8,
                'jumlah_ulasan' => 2450,
                'jam_buka' => '00:00',
                'jam_tutup' => '23:59',
                'harga_tiket' => 0,
                'is_gratis' => true,
                'fasilitas' => json_encode(['Spot Foto Malam', 'Kuliner Malam', 'Jalur Pejalan Kaki']),
                'status' => 'aktif',
            ],
            [
                'nama' => 'Masjid Raya Sumatera Barat',
                'slug' => 'masjid-raya-sumatera-barat',
                'kategori' => 'Wisata Religi & Arsitektur',
                'lokasi' => 'Padang Utara',
                'kecamatan' => 'Padang Utara',
                'deskripsi' => 'Landmark mahakarya arsitektur tahan gempa berbentuk gonjong bentangan kain segitiga.',
                'deskripsi_singkat' => 'Landmark mahakarya arsitektur tahan gempa berbentuk gonjong.',
                'gambar' => null,
                'rating' => 4.9,
                'jumlah_ulasan' => 4120,
                'jam_buka' => '04:00',
                'jam_tutup' => '22:00',
                'harga_tiket' => 0,
                'is_gratis' => true,
                'fasilitas' => json_encode(['Taman Hijau', 'Menara Pandang', 'Parkir Bus Luas']),
                'status' => 'aktif',
            ],
            // Tambahkan destinasi lain jika perlu
        ];

        foreach ($data as $item) {
            Destinasi::create($item);
        }
    }
}
