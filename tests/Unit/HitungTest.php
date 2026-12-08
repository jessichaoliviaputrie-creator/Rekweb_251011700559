<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\HitungService;

class HitungTest extends TestCase
{
    public function test_hitung_total_harga(): void
    {
        $hitung = new HitungService();

        $hasil = $hitung->hitungTotal(5000, 3);

        $this->assertEquals(15000, $hasil);
    }
}