<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\ProductDebugService;
use InvalidArgumentException;

class ProductDebugServiceTest extends TestCase
{
    protected ProductDebugService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ProductDebugService();
    }

    public function test_hitung_harga_setelah_diskon_produk()
    {
        $hasil = $this->service->hitungHargaDiskon(10000, 10);

        $this->assertEquals(9000, $hasil);

        $hasilTanpaDiskon = $this->service->hitungHargaDiskon(10000, 0);

        $this->assertEquals(10000, $hasilTanpaDiskon);
    }

    public function test_hitung_harga_diskon_melempar_exception_jika_persen_tidak_valid()
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->hitungHargaDiskon(10000, 150);
    }

    public function test_hitung_total_nilai_aset_stok_produk()
    {
        $hasil = $this->service->hitungNilaiAsetStok(10000, 5);

        $this->assertEquals(50000, $hasil);
    }

    public function test_cek_status_stok_produk()
    {
        $this->assertTrue($this->service->cekStatusStok(10));

        $this->assertFalse($this->service->cekStatusStok(0));
    }
}