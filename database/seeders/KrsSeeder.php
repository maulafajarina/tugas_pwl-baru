<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('krs')->insert([

            [
                'npm' => '220001',
                'kode_matakuliah' => 'KD001'
            ],

            [
                'npm' => '220002',
                'kode_matakuliah' => 'RPL01'
            ],

            [
                'npm' => '220003',
                'kode_matakuliah' => 'BD002'
            ]

        ]);
    }
}