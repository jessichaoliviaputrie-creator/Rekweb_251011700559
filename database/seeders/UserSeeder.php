<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat akun user biasa
        User::updateOrCreate(
            ['email' => 'user@gmail.com'], // Ganti dengan email user yang diinginkan
            [
                'name' => 'User Biasa',
                'password' => Hash::make('user123'), // Ganti dengan password pilihan Anda
                'role' => 'user',
            ]
        );

        // Jika ingin menambahkan beberapa user sekaligus, Anda bisa gunakan loop atau create tambahan:
        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Mahasiswa',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );
    }
}