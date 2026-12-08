<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

if (!function_exists('hitun')) {
    function hitung($harga, $jumlah)
    {
        return $harga * $jumlah;
    }
}

class HitungTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_hitung_total_harga()
    {
        $hasil = hitung(5000, 3);
        $this->assertEquals(15000, $hasil);
    }
}
