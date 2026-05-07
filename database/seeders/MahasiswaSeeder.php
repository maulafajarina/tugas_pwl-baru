<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswa')->insert([

    [
        'npm' => '220001',
        'nidn' => 'D001',
        'nama' => 'Maula Fajarina K'
    ],

    [
        'npm' => '220002',
        'nidn' => 'D002',
        'nama' => 'Wildan Dwi S'
    ],

    [
        'npm' => '220003',
        'nidn' => 'D003',
        'nama' => 'Lalapooh'
    ]

]);
    }
}