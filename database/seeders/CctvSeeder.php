<?php

namespace Database\Seeders;

use App\Models\Cctv;
use Illuminate\Database\Seeder;

class CctvSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'kecamatan' => 'Padang Utara',
                'address'   => 'Kawasan UPTD Pasar Alai, Kec. Padang Utara, Kota Padang',
                'latitude'  => -0.9249678856824113,
                'longitude' => 100.36694940970531,
                'cameras'   => [
                    ['name' => 'UPTD Pasar Alai (Kamera 1)', 'id' => '8s3Tozcz-txQo-Tnb8-AF6r-49WaCG3aP2is'],
                    ['name' => 'UPTD Pasar Alai (Kamera 2)', 'id' => 'HaA7Kyfr-kD8H-8Das-L8Xi-KAbCnhJOIj4r'],
                    ['name' => 'UPTD Pasar Alai (Kamera 3)', 'id' => 'gbDCn1H5-5O1X-nGiw-oFbk-hoi8iccOfAyf'],
                    ['name' => 'UPTD Pasar Alai (Kamera 4)', 'id' => 'tswPljNS-izXr-70K4-T0AB-wBcTsNuePkQy'],
                ],
            ],
            [
                'kecamatan' => 'Padang Selatan',
                'address'   => 'Puskesmas Pemancungan, Kec. Padang Selatan, Kota Padang',
                'latitude'  => -0.9616575,
                'longitude' => 100.3692451,
                'cameras'   => [
                    ['name' => 'Puskesmas Pemancungan (Kamera 1)', 'id' => 'BvkRcg6x-iAEe-oL0A-UFqk-NhVythgOra3x'],
                    ['name' => 'Puskesmas Pemancungan (Kamera 2)', 'id' => 'CN9uygIX-8h5q-rAIw-x5zR-3NT6P4MPduuO'],
                ],
            ],
            [
                'kecamatan' => 'Nanggalo',
                'address'   => 'Kawasan UPTD Pasar Nanggalo, Kec. Nanggalo, Kota Padang',
                'latitude'  => -0.8964716511733156,
                'longitude' => 100.3684288137788,
                'cameras'   => [
                    ['name' => 'UPTD Pasar Nanggalo (Kamera 1)', 'id' => 'DKYYSz9I-TifQ-AMEx-ODQ0-SMnaxa25oFHu'],
                    ['name' => 'UPTD Pasar Nanggalo (Kamera 2)', 'id' => 'ITYquU2X-L23y-4CWs-JhhL-A69xcNtwkG1T'],
                    ['name' => 'UPTD Pasar Nanggalo (Kamera 3)', 'id' => 'OjEAGH6L-kVMK-j6q8-UEde-Cmub6yVqBEio'],
                    ['name' => 'UPTD Pasar Nanggalo (Kamera 4)', 'id' => 'YaGqI6yZ-shWQ-dcj4-Knxf-gpqNhH5664XL'],
                ],
            ],
            [
                'kecamatan' => 'Padang Barat',
                'address'   => 'MPP Plaza Andalas, Jl. Pemuda, Kec. Padang Barat, Kota Padang',
                'latitude'  => -0.9500747,
                'longitude' => 100.354473,
                'cameras'   => [
                    ['name' => 'MPP Plaza Andalas (Kamera 1)', 'id' => 'EbjNcrLc-dwc7-nTcp-6BDo-21RlOefC33gs'],
                    ['name' => 'MPP Plaza Andalas (Kamera 2)', 'id' => 'VRRT6WdZ-hPxA-cOE3-xnWd-0Ly6xYi3ImYX'],
                ],
            ],
            [
                'kecamatan' => 'Kuranji',
                'address'   => 'Kawasan UPTD Pasar Belimbing, Kec. Kuranji, Kota Padang',
                'latitude'  => -0.8977937212159345,
                'longitude' => 100.42038382912004,
                'cameras'   => [
                    ['name' => 'UPTD Pasar Belimbing (Kamera 1)', 'id' => 'Ilnm4lTw-fp5C-EtQn-SOqq-4RYFC3t6XosT'],
                    ['name' => 'UPTD Pasar Belimbing (Kamera 2)', 'id' => 'S1SEA7I7-HIw2-WwG5-9qKn-fLAfNk9ni7qI'],
                    ['name' => 'UPTD Pasar Belimbing (Kamera 3)', 'id' => 'bk53IoWu-Ehxi-N4ZP-RzQ7-xbivBJ1fbCLb'],
                ],
            ],
            [
                'kecamatan' => 'Lubuk Kilangan',
                'address'   => 'Kawasan UPTD Pasar Bandar Buat, Kec. Lubuk Kilangan, Kota Padang',
                'latitude'  => -0.9487059708635516,
                'longitude' => 100.43538925212835,
                'cameras'   => [
                    ['name' => 'UPTD Pasar Bandar Buat (Kamera 1)', 'id' => 'JTeBW63A-JbNf-aCwi-2GKO-4XypAEmI0lTB'],
                    ['name' => 'UPTD Pasar Bandar Buat (Kamera 2)', 'id' => 'U5nRqozZ-ptJE-zMsg-jlcm-wIoEs1ZgQ9fT'],
                    ['name' => 'UPTD Pasar Bandar Buat (Kamera 3)', 'id' => 'l90euajC-qLnI-87fg-W9H7-XYS1vogJI34H'],
                    ['name' => 'UPTD Pasar Bandar Buat (Kamera 4)', 'id' => 'yoG5OeMU-oR9h-fIt4-vtyS-C3rtrmAIGn5s'],
                ],
            ],
            [
                'kecamatan' => 'Padang Utara',
                'address'   => 'Puskesmas Ulak Karang, Kec. Padang Utara, Kota Padang',
                'latitude'  => -0.9204066,
                'longitude' => 100.3533577,
                'cameras'   => [
                    ['name' => 'Puskesmas Ulak Karang (Kamera 1)', 'id' => 'TDuUtIxG-z4eP-9cLi-zWYN-I91O6KeSXeJX'],
                    ['name' => 'Puskesmas Ulak Karang (Kamera 2)', 'id' => 'uRkmNtLk-CUZz-nxUY-bFeS-C6FtmRZSKBMf'],
                ],
            ],
            [
                'kecamatan' => 'Koto Tangah',
                'address'   => 'Kompleks Balaikota Padang, Aie Pacah, Kec. Koto Tangah, Kota Padang',
                'latitude'  => -0.8754447,
                'longitude' => 100.3878065,
                'cameras'   => [
                    ['name' => 'Balaikota - Belakang Pos Masuk', 'id' => 'wKejugE6-n9TW-Qxl1-tsE0-tbZ6BE0kBS2T'],
                    ['name' => 'Balaikota - Bundaran',           'id' => 'rFcDZXdD-eg40-9TI8-ch2t-T7XDYGwi5bje'],
                    ['name' => 'Balaikota - Gerbang Masuk',      'id' => 'eapqWwwq-Zrt5-RZjS-ou4E-aEZRybsjb1MN'],
                    ['name' => 'Balaikota - Lapangan Apeksi',    'id' => 'rnl0x2Ip-TMJz-nAud-ZdCX-ILoj6TqkISWP'],
                    ['name' => 'Balaikota - Lapangan Apel',      'id' => 'YPINFGp4-kY32-VwVF-VcFl-ZCiK0Gqe1Iud'],
                    ['name' => 'Balaikota - Pintu Keluar',       'id' => 'oenBR9SL-2hAp-HFPP-30KG-sjLChXQ9pyDj'],
                ],
            ],
            [
                'kecamatan' => 'Padang Timur',
                'address'   => 'Kantor Bapenda Kota Padang, Jl. Sawahan No. 50, Kec. Padang Timur, Kota Padang',
                'latitude'  => -0.9452582,
                'longitude' => 100.3690758,
                'cameras'   => [
                    ['name' => 'Bapenda Kota Padang', 'id' => 'dou2UFBz-QFaX-J6ac-IWxD-x7Y2zDyH4rgO'],
                ],
            ],
        ];

        // Geseran tipis agar pin multi-kamera di lokasi yang sama tetap bisa diklik satu per satu
        $offsets = [
            [0.0, 0.0],
            [0.0, 0.00014],
            [0.00014, 0.0],
            [0.00014, 0.00014],
            [-0.00014, 0.0],
            [-0.00014, 0.00014],
        ];

        foreach ($locations as $loc) {
            foreach ($loc['cameras'] as $index => $cam) {
                $offset    = $offsets[$index] ?? [0.0, 0.0];
                $streamUrl = "https://streamcctv.padang.go.id:3000/stream/{$cam['id']}/channel/0/hlsll/live/index.m3u8";

                Cctv::updateOrCreate(
                    ['stream_url' => Cctv::sanitizeStreamUrl($streamUrl)],
                    [
                        'name'       => $cam['name'],
                        'kecamatan'  => $loc['kecamatan'],
                        'address'    => $loc['address'],
                        'latitude'   => round($loc['latitude'] + $offset[0], 7),
                        'longitude'  => round($loc['longitude'] + $offset[1], 7),
                        'use_proxy'  => true,
                        'is_active'  => true,
                    ]
                );
            }
        }
    }
}
