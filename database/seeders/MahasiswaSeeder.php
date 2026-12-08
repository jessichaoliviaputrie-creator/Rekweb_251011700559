<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'id' => 1,
            'nim' => '2210114001',
            'nama' => 'Ahmad Rizky',
            'jurusan' => 'Teknik Informatika',
        ]);

        Mahasiswa::create([
            'id' => 2,
            'nim' => '2210114002',
            'nama' => 'Siti Nurhaliza',
            'jurusan' => 'Sistem Informasi',
        ]);
    }
}