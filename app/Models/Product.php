<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Import HasFactory
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory; // 2. Gunakan trait HasFactory

    protected $fillable = [
        'category_id', // 3. Tambahkan category_id relasi
        'title',       // Ubah 'name' menjadi 'title' sesuai migration produk
        'description',
        'price',
        'stock',
        'image',       // 4. Tambahkan field image
        'created_at',
        'updated_at',
    ];
}
