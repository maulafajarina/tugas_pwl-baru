<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dosen')->insert([

            [
                'nidn' => 'D001',
                'nama' => 'Lalan Jaelani'
            ],

            [
                'nidn' => 'D002',
                'nama' => 'Finsa Nurpandi'
            ],

            [
                'nidn' => 'D003',
                'nama' => 'Sri wirdaningsih'
            ],

            [
                'nidn' => 'D004',
                'nama' => 'Ai Rukmini'
            ],

            [
                'nidn' => 'D005',
                'nama' => 'Siti Nazilah'
            ],

            [
                'nidn' => 'D006',
                'nama' => 'Kany Legiawan'
            ],

            [
                'nidn' => 'D007',
                'nama' => 'Tarmin Abdulghani'
            ],

            [
                'nidn' => 'D008',
                'nama' => 'Diny Syarifah'
            ],

            [
                'nidn' => 'D009',
                'nama' => 'Siti Sarah'
            ]

        ]);
    }
}