<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'id' => 1, // Sesuai dengan category_id yang dipanggil di ProductSeeder
            'name' => 'Elektronik', // Sesuaikan kolom tabel Anda (misal: name / title)
        ]);
    }
}