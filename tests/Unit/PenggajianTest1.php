<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class PenggajianTest extends TestCase
{
    /**
     * Menguji keakuratan kalkulasi gaji kotor dan potongan pajak.
     */
    public function test_kalkulasi_gaji_bersih_berhasil(): void
    {
        $gajiPokok = 8000000;
        $tunjangan = 2000000;
        $pajakPercent = 5;

        $gajiKotor = $gajiPokok + $tunjangan; // 10.000.000
        $potongan = $gajiKotor * ($pajakPercent / 100); // 500.000
        $gajiBersih = $gajiKotor - $potongan; // 9.500.000

        $this->assertEquals(10000000, $gajiKotor);
        $this->assertEquals(500000, $potongan);
        $this->assertEquals(9500000, $gajiBersih);
    }
}