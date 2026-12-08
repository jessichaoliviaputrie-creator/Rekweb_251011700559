<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CategorySeeder; // Pastikan seeder kategori di-import
use Database\Seeders\ProductSeeder;
use Database\Seeders\AdminSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class, // <-- Masukkan CategorySeeder di sini agar jalan duluan
            ProductSeeder::class,
            UserSeeder::class,
            AdminSeeder::class,
        ]);
    }
}