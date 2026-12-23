<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\FotoDestinasi;
use App\Models\Kategori;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class WisataIntegrasiSeeder extends Seeder
{
    private array $u = [];

    private function img(string $prefix, string $nama, ?int $i = null): ?string
    {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $nama), '-'));
        $path = "images/seed/{$prefix}-{$slug}" . ($i ? "-{$i}" : '') . '.jpg';

        return is_file(public_path($path)) ? $path : null;
    }

    public function run(): void
    {
        $dataPath = __DIR__ . '/data/ruangpadang.php';
        if (! is_file($dataPath)) {
            $this->command?->error('File database/seeders/data/ruangpadang.php tidak ditemukan.');
            return;
        }

        mt_srand(2026);
        $data = require $dataPath;

        $this->seedUsersWisata();

        // 1. Kategori Wisata
        $kat = [];
        foreach ($data['kategori'] ?? [] as [$nama, $slug, $ikon]) {
            $kat[$slug] = Kategori::firstOrCreate(
                ['slug' => $slug],
                ['nama' => $nama, 'ikon' => $ikon]
            );
        }

        // 2. Destinasi & Foto Destinasi
        $dest = [];
        foreach ($data['destinasi'] ?? [] as [$nama, $k, $peng, $alamat, $lat, $lng, $jam, $harga, $kontak, $ilus, $status, $desk]) {
            if (! isset($kat[$k])) {
                continue;
            }

            $pengelola = ($peng && isset($this->u[$peng])) ? $this->u[$peng] : null;
            $slug = Str::slug($nama);

            $d = Destinasi::updateOrCreate(
                ['slug' => $slug],
                [
                    'kategori_id' => $kat[$k]->id,
                    'pengelola_id' => $pengelola?->id,
                    'created_by' => $pengelola?->id ?? $this->u['admin']->id,
                    'nama' => $nama,
                    'deskripsi' => $desk,
                    'alamat' => str_contains($alamat, 'Kota Padang') ? $alamat : $alamat . ', Kota Padang, Sumatera Barat',
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'jam_operasional' => $jam,
                    'harga_tiket' => $harga,
                    'kontak' => $kontak,
                    'status_verifikasi' => $status,
                    'is_published' => $status === 'disetujui',
                    'catatan_verifikasi' => $status === 'ditolak'
                        ? 'Deskripsi terlalu singkat, jam operasional & harga belum diisi, serta foto belum menggambarkan lokasi. Mohon dilengkapi.'
                        : null,
                    'diverifikasi_oleh' => $status !== 'menunggu' ? $this->u['admin']->id : null,
                    'diverifikasi_pada' => $status !== 'menunggu' ? now()->subDays(mt_rand(5, 60)) : null,
                ]
            );

            for ($i = 1; $i <= 3; $i++) {
                if ($path = $this->img('dest', $nama, $i)) {
                    FotoDestinasi::firstOrCreate(
                        ['destinasi_id' => $d->id, 'path' => $path],
                        ['is_sampul' => $i === 1]
                    );
                }
            }

            $dest[$nama] = $d;
        }

        $this->command?->info('✓ Modul Wisata: ' . count($dest) . ' destinasi berhasil disinkronkan.');

        // 3. Ulasan Wisata (hanya jika tabel ulasan dan data komentar tersedia)
        if (Schema::hasTable('ulasan') && ! empty($data['komentar'])) {
            $this->seedUlasanWisata($data['komentar'], $dest);
            $this->command?->info('✓ Ulasan & rating wisata berhasil dihitung.');
        }
    }

    private function seedUsersWisata(): void
    {
        $hasNoHp = Schema::hasColumn('users', 'no_hp');
        $hasRole = Schema::hasColumn('users', 'role');
        $hasActive = Schema::hasColumn('users', 'is_active');

        $buatUser = function (string $name, string $email, string $role, bool $active = true) use ($hasNoHp, $hasRole, $hasActive): User {
            $attrs = [
                'name' => $name,
                'password' => Hash::make('password'),
            ];
            if ($hasRole) {
                $attrs['role'] = $role;
            }
            if ($hasActive) {
                $attrs['is_active'] = $active;
            }
            if ($hasNoHp) {
                $attrs['no_hp'] = '0812' . mt_rand(10000000, 99999999);
            }

            return User::firstOrCreate(['email' => $email], $attrs);
        };

        $akun = [
            'admin' => ['Admin Dinas Pariwisata Padang', 'admin@ruangpadang.id', 'admin'],
            'pengelola' => ['Rahmat Hidayat (Pengelola Pesisir)', 'pengelola@ruangpadang.id', 'pengelola'],
            'pengelola2' => ['Yulia Fitri (Pengelola Bungus & Museum)', 'pengelola2@ruangpadang.id', 'pengelola'],
            'wisatawan' => ['Anita Putri', 'wisatawan@ruangpadang.id', 'wisatawan'],
        ];

        foreach ($akun as $key => [$name, $email, $role]) {
            $this->u[$key] = $buatUser($name, $email, $role);
        }

        $buatUser('Pengelola Lama (nonaktif)', 'nonaktif@ruangpadang.id', 'pengelola', false);

        $namaWisatawan = [
            'Budi Santoso', 'Siti Aisyah', 'Dedi Kurniawan', 'Rina Marlina',
            'Fajar Pratama', 'Nadia Salsabila', 'Andi Saputra', 'Melati Kusuma',
            'Rizky Ramadhan', 'Dewi Lestari', 'Hendra Wijaya', 'Putri Ayu',
            'Yoga Prasetyo', 'Lina Marlina', 'Taufik Hidayat', 'Sarah Amelia',
        ];

        foreach ($namaWisatawan as $i => $n) {
            $this->u['w' . $i] = $buatUser($n, Str::slug($n, '.') . '@mail.test', 'wisatawan');
        }
    }

    private function seedUlasanWisata(array $komentar, array $dest): void
    {
        $orang = array_values(array_filter(
            $this->u,
            fn (User $u) => ($u->role ?? 'wisatawan') === 'wisatawan'
        ));

        $pickRating = function (float $bias): int {
            $r = mt_rand(1, 100) / 100;
            $nilai = match (true) {
                $r < 0.05 => 2,
                $r < 0.15 + $bias => 3,
                $r < 0.45 + $bias => 4,
                default => 5,
            };

            return max(1, $nilai - ($r < 0.02 ? 1 : 0));
        };

        foreach ($dest as $d) {
            if ($d->status_verifikasi !== 'disetujui') {
                continue;
            }

            $daftarUser = $orang;
            shuffle($daftarUser);
            $jumlah = mt_rand(3, min(12, count($daftarUser)));
            $bias = mt_rand(0, 20) / 100;

            foreach (array_slice($daftarUser, 0, $jumlah) as $user) {
                $rating = $pickRating($bias);
                $pilihanTeks = $komentar[$rating] ?? ['Tempatnya bagus dan nyaman dikunjungi.'];
                $teks = $pilihanTeks[array_rand($pilihanTeks)];

                $ulasan = Ulasan::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'jenis' => 'wisata',
                        'referensi_id' => $d->id,
                    ],
                    [
                        'nama' => $user->name,
                        'rating' => $rating,
                        'komentar' => $teks,
                        'status' => 'tampil',
                    ]
                );

                if ($ulasan->wasRecentlyCreated) {
                    $t = now()->subDays(mt_rand(1, 200))->subMinutes(mt_rand(0, 1000));
                    $ulasan->forceFill(['created_at' => $t, 'updated_at' => $t])->saveQuietly();
                }
            }

            $ringkasan = Ulasan::where('jenis', 'wisata')
                ->where('referensi_id', $d->id)
                ->where('status', 'tampil')
                ->selectRaw('COUNT(*) as total, COALESCE(AVG(rating), 0) as rata')
                ->first();

            $d->update([
                'jumlah_ulasan' => (int) ($ringkasan->total ?? 0),
                'rating_rata' => round((float) ($ringkasan->rata ?? 0), 1),
            ]);
        }
    }
}
