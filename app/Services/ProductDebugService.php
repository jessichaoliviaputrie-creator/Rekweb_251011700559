<?php

namespace App\Services;

use InvalidArgumentException;

class ProductDebugService
{
    // Menghitung harga setelah diskon
    public function hitungHargaDiskon($harga, $persen)
    {
        if ($persen < 0 || $persen > 100) {
            throw new InvalidArgumentException(
                'Persentase diskon tidak valid'
            );
        }

        return $harga - ($harga * $persen / 100);
    }

    // Menghitung total nilai aset stok produk
    public function hitungNilaiAsetStok($harga, $stok)
    {
        return $harga * $stok;
    }

    // Mengecek status stok produk
    public function cekStatusStok($stok)
    {
        return $stok > 0;
    }
}