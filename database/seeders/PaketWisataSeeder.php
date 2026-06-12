<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaketWisataSeeder extends Seeder
{
    public function run(): void
    {
        $pakets = [
            [
                'nama'      => 'Paket 1: Pesona Laut Kidul',
                'slug'      => 'pesona-laut-kidul',
                'deskripsi' => 'Menikmati keindahan pantai selatan Yogyakarta yang eksotis.',
                'durasi'    => '1 Hari',
                'foto'      => 'images/poster-1.png',
                'destinasi' => json_encode(['Pantai Ngobaran','Puncak Segoro','Pantai Parangtritis','Obelix Sea View']),
                'termasuk'  => json_encode(['Mobil private & BBM','Driver Wisata','Tiket Masuk & Parkir','Air Mineral']),
                'is_active' => true,
            ],
            [
                'nama'      => 'Paket 2: Studio Alam & VW Safari',
                'slug'      => 'studio-alam-vw-safari',
                'deskripsi' => 'Perpaduan wisata unik studio alam dan seru naik VW klasik.',
                'durasi'    => '1 Hari',
                'foto'      => 'images/poster-2.png',
                'destinasi' => json_encode(['Studio Alam Gamplong','VW Safari','Pantai Parangtritis','Obelix Sea View']),
                'termasuk'  => json_encode(['Mobil private & BBM','Driver Wisata','Tiket Masuk & Tiket VW','Parkir & Air Mineral']),
                'is_active' => true,
            ],
            [
                'nama'      => 'Paket 3: Jeep Merapi & Prambanan',
                'slug'      => 'jeep-merapi-prambanan',
                'deskripsi' => 'Serunya naik Jeep di lereng Merapi lalu kagumi megahnya Prambanan.',
                'durasi'    => '1 Hari',
                'foto'      => 'images/poster-3.png',
                'destinasi' => json_encode(['Jeep Lava Tour Merapi','Candi Prambanan','Heha Sky View','Tebing Breksi']),
                'termasuk'  => json_encode(['Mobil private & BBM','Driver Wisata','Tiket Masuk & Tiket Jeep','Parkir & Air Mineral']),
                'is_active' => true,
            ],
            [
                'nama'      => 'Paket 4: Eksotis Pantai Drini',
                'slug'      => 'eksotis-pantai-drini',
                'deskripsi' => 'Jelajahi deretan pantai eksotis Gunungkidul yang memukau.',
                'durasi'    => '1 Hari',
                'foto'      => 'images/poster-4.png',
                'destinasi' => json_encode(['Pantai Drini','Pantai Slili','Segara by Innesya','Obelix Sea View']),
                'termasuk'  => json_encode(['Mobil private & BBM','Driver Wisata','Tiket Masuk Wisata','Parkir & Air Mineral']),
                'is_active' => true,
            ],
            [
                'nama'      => 'Paket 5: Borobudur & VW Safari',
                'slug'      => 'borobudur-vw-safari',
                'deskripsi' => 'Warisan dunia UNESCO Borobudur dipadukan serunya VW Safari.',
                'durasi'    => '1 Hari',
                'foto'      => 'images/poster-5.png',
                'destinasi' => json_encode(['Candi Borobudur','VW Safari','Bukit Rhema','Ketep Pass']),
                'termasuk'  => json_encode(['Mobil private & BBM','Driver Wisata','Tiket Masuk & Tiket VW','Parkir & Air Mineral']),
                'is_active' => true,
            ],
            [
                'nama'      => 'Paket 6: Pinus & Gumuk Pasir',
                'slug'      => 'pinus-gumuk-pasir',
                'deskripsi' => 'Dari sejuknya hutan pinus ke padang pasir ala Sahara Jogja.',
                'durasi'    => '1 Hari',
                'foto'      => 'images/poster-6.png',
                'destinasi' => json_encode(['Hutan Pinus Mangunan','Jeep Gumuk Pasir','Pantai Parangtritis','Obelix Sea View']),
                'termasuk'  => json_encode(['Mobil private & BBM','Driver Wisata','Tiket Masuk & Tiket Jeep','Parkir & Air Mineral']),
                'is_active' => true,
            ],
            [
                'nama'      => 'Paket 7: Bhumi Merapi & Candi',
                'slug'      => 'bhumi-merapi-candi',
                'deskripsi' => 'Kombinasi petualangan Merapi dan keagungan candi bersejarah.',
                'durasi'    => '1 Hari',
                'foto'      => 'images/poster-7.png',
                'destinasi' => json_encode(['Jeep Lava Tour Merapi','Bhumi Merapi','Candi Prambanan','Heha Sky View']),
                'termasuk'  => json_encode(['Mobil private & BBM','Driver Wisata','Tiket Masuk & Tiket Jeep','Parkir & Air Mineral']),
                'is_active' => true,
            ],
        ];

        $hargaList = [
            'pesona-laut-kidul'     => [[2,475000],[3,360000],[4,305000],[5,275000],[10,255000],[14,230000],[19,210000]],
            'studio-alam-vw-safari' => [[2,655000],[3,465000],[4,370000],[5,350000],[10,340000],[14,310000],[19,280000]],
            'jeep-merapi-prambanan' => [[2,710000],[3,520000],[4,425000],[5,355000],[10,340000],[14,315000],[19,297000]],
            'eksotis-pantai-drini'  => [[2,450000],[3,320000],[4,270000],[5,230000],[10,210000],[14,170000],[19,150000]],
            'borobudur-vw-safari'   => [[2,695000],[3,525000],[4,435000],[6,410000],[10,390000],[14,355000],[19,335000]],
            'pinus-gumuk-pasir'     => [[2,695000],[3,505000],[4,400000],[5,340000],[10,330000],[14,310000],[19,290000]],
            'bhumi-merapi-candi'    => [[2,740000],[3,540000],[4,470000],[5,360000],[10,355000],[14,345000],[19,325000]],
        ];

        foreach ($pakets as $paket) {
            $id = DB::table('paket_wisata')->insertGetId(array_merge($paket, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            foreach ($hargaList[$paket['slug']] as [$jumlah, $harga]) {
                DB::table('harga_paket')->insert([
                    'paket_wisata_id' => $id,
                    'jumlah_orang'    => $jumlah,
                    'harga_per_orang' => $harga,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        }
    }
}