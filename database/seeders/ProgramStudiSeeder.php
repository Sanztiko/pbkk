<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProgramStudi;


class ProgramStudiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProgramStudi::create([
            'nama_prodi' => 'Teknik Informatika',
            'fakultas' => 'Teknik'
        ]);

        ProgramStudi::create([
            'nama_prodi' => 'Sistem Informasi',
            'fakultas' => 'Ilmu Komputer'
        ]);
    }
}
