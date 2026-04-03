<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('jadwal')->insert([
            'mata_kuliah' => 'Matematika Informatika',
            'tanggal' => '2026-03-18'
        ]);

        DB::table('tugas')->insert([
            'mata_kuliah' => 'Pemrograman Web',
            'deadline' => '2026-03-18',
            'deskripsi' => 'Membuat CRUD Laravel'
        ]);
    }
}