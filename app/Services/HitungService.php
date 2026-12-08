<?php

namespace App\Services;

class HitungService
{
    public function hitungTotal(int $harga, int $jumlah): int
    {
        return $harga * $jumlah;
    }
}