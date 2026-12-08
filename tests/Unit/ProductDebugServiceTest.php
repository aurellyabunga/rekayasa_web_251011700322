<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\ProductDebugService;

class ProductDebugServiceTest extends TestCase
{
    protected ProductDebugService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ProductDebugService();
    }

    // Menguji total harga produk
    public function test_hitung_total_harga()
    {
        $hasil = $this->service->hitungTotalHarga(5000, 3);

        $this->assertEquals(15000, $hasil);
    }

    // Menguji perhitungan diskon
    public function test_hitung_harga_setelah_diskon()
    {
        $hasil = $this->service->hitungDiskon(100000, 10);

        $this->assertEquals(90000, $hasil);
    }

    // Menguji diskon dengan persentase tidak valid
    public function test_diskon_tidak_valid()
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->service->hitungDiskon(100000, 150);
    }

    // Menguji total nilai stok produk
    public function test_hitung_total_nilai_stok()
    {
        $hasil = $this->service->hitungTotalNilaiStok(5000, 10);

        $this->assertEquals(50000, $hasil);
    }

    // Menguji status stok produk
    public function test_cek_status_stok()
    {
        $this->assertEquals(
            'Tersedia',
            $this->service->cekStatusStok(10)
        );

        $this->assertEquals(
            'Habis',
            $this->service->cekStatusStok(0)
        );
    }
}