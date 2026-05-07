<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('matakuliah')->insert([

            [
                'kode_matakuliah' => 'KD001',
                'nama_matakuliah' => 'Komunikasi Data',
                'sks' => 3
            ],

            [
                'kode_matakuliah' => 'IG001',
                'nama_matakuliah' => 'IT Governance',
                'sks' => 3
            ],

            [
                'kode_matakuliah' => 'JK001',
                'nama_matakuliah' => 'Jaringan Komputer',
                'sks' => 3
            ],

            [
                'kode_matakuliah' => 'RPL01',
                'nama_matakuliah' => 'Rekayasa Perangkat Lunak',
                'sks' => 3
            ],

            [
                'kode_matakuliah' => 'WEB02',
                'nama_matakuliah' => 'Pemrograman Web 2',
                'sks' => 3
            ],

            [
                'kode_matakuliah' => 'MM001',
                'nama_matakuliah' => 'Multimedia',
                'sks' => 3
            ],

            [
                'kode_matakuliah' => 'IMK01',
                'nama_matakuliah' => 'Interaksi Manusia dan Komputer',
                'sks' => 3
            ],

            [
                'kode_matakuliah' => 'BD002',
                'nama_matakuliah' => 'Basis Data 2',
                'sks' => 3
            ]

        ]);
    }
}