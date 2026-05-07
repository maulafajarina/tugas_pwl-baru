<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jadwal')->insert([

            [
                'kode_matakuliah' => 'KD001',
                'nidn' => 'D001',
                'kelas' => 'A',
                'hari' => 'Senin',
                'jam' => '08:00:00'
            ],

            [
                'kode_matakuliah' => 'RPL01',
                'nidn' => 'D002',
                'kelas' => 'B',
                'hari' => 'Rabu',
                'jam' => '10:30:00'
            ],

            [
                'kode_matakuliah' => 'BD002',
                'nidn' => 'D003',
                'kelas' => 'C',
                'hari' => 'Sabtu',
                'jam' => '10:30:00'
            ]

        ]);
    }
}