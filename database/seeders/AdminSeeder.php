<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Opsional: Turunkan role akun lain jika diperlukan
        User::where('role', 'admin')
            ->where('email', '!=', 'jesica1@gmail.com')
            ->update(['role' => 'user']);

        // Membuat atau memperbarui akun admin utama secara otomatis
        User::updateOrCreate(
            ['email' => 'jesica1@gmail.com'], // Kunci pencarian
            [
                'name' => 'Jessicha', // Sesuaikan nama Anda
                'password' => Hash::make('jeje123'), // Ganti dengan password yang diinginkan
                'role' => 'admin',
            ]
        );
    }
}