<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'category_id' => 1,
            'title' => 'Laptop Lenovo',
            'description' => 'Laptop untuk kebutuhan perkuliahan',
            'price' => 8000000,
            'stock' => 10,
        ]);

        Product::create([
            'category_id' => 1,
            'title' => 'Mouse Logitech',
            'description' => 'Mouse wireless untuk komputer',
            'price' => 250000,
            'stock' => 25,
        ]);

        Product::create([
            'category_id' => 1,
            'title' => 'Keyboard Mechanical',
            'description' => 'Keyboard untuk kebutuhan pemrograman',
            'price' => 750000,
            'stock' => 15,
        ]);
    }
}
