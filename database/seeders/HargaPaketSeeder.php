<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HargaPaketSeeder extends Seeder
{
    public function run(): void
    {
        // Harga untuk paket 1 hari (id 1-4)
        $paket1HariIds = [1, 2, 3, 4];
        $harga1Hari = [
            ['jumlah_orang' => 2,  'harga_per_orang' => 455000],
            ['jumlah_orang' => 3,  'harga_per_orang' => 340000],
            ['jumlah_orang' => 4,  'harga_per_orang' => 280000],
            ['jumlah_orang' => 5,  'harga_per_orang' => 250000],
            ['jumlah_orang' => 10, 'harga_per_orang' => 250000],
            ['jumlah_orang' => 14, 'harga_per_orang' => 205000],
            ['jumlah_orang' => 19, 'harga_per_orang' => 190000],
        ];

        foreach ($paket1HariIds as $paketId) {
            foreach ($harga1Hari as $harga) {
                DB::table('harga_paket')->insert([
                    'paket_wisata_id' => $paketId,
                    'jumlah_orang'    => $harga['jumlah_orang'],
                    'harga_per_orang' => $harga['harga_per_orang'],
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }
        }

        // Harga untuk paket 2 hari 1 malam (id 5) - lebih mahal
        $harga2Hari = [
            ['jumlah_orang' => 2,  'harga_per_orang' => 750000],
            ['jumlah_orang' => 3,  'harga_per_orang' => 620000],
            ['jumlah_orang' => 4,  'harga_per_orang' => 550000],
            ['jumlah_orang' => 5,  'harga_per_orang' => 500000],
            ['jumlah_orang' => 10, 'harga_per_orang' => 480000],
            ['jumlah_orang' => 14, 'harga_per_orang' => 420000],
            ['jumlah_orang' => 19, 'harga_per_orang' => 390000],
        ];

        foreach ($harga2Hari as $harga) {
            DB::table('harga_paket')->insert([
                'paket_wisata_id' => 5,
                'jumlah_orang'    => $harga['jumlah_orang'],
                'harga_per_orang' => $harga['harga_per_orang'],
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
    }
}
