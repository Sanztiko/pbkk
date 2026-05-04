<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mahasiswa::create([
            'nama' => 'Ahmad',
            'nim' => '12345',
            'program_studi' => 1,
            'tempat_lahir' => 'Bandung',
            'tgl_lahir' => '2000-01-01'
        ]);

        Mahasiswa::create([
            'nama' => 'Yodi',
            'nim' => '67890',
            'program_studi' => 2,
            'tempat_lahir' => 'Bandung',
            'tgl_lahir' => '2000-01-01'
        ]);
    }
}
