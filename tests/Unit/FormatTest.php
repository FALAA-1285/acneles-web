<?php

namespace Tests\Unit;

use App\Support\Format;
use PHPUnit\Framework\TestCase;

/**
 * Format angka harus sama dengan `toLocaleString("id-ID", …)` di versi Next.js.
 */
class FormatTest extends TestCase
{
    public function test_persen_memakai_koma_desimal_maksimal_dua_digit(): void
    {
        $this->assertSame('93,33%', Format::persen(93.33));
        $this->assertSame('94,75%', Format::persen(94.75));
        $this->assertSame('70,2%', Format::persen(70.2));
        $this->assertSame('90%', Format::persen(90));
        $this->assertSame('23%', Format::persen(23));
    }

    public function test_angka_dengan_jumlah_desimal_minimum(): void
    {
        $this->assertSame('92,00', Format::angka(92, 2));
        $this->assertSame('0,8858', Format::angka(0.8858, 4));
        $this->assertSame('0,9057', Format::angka(0.9057, 4));
    }

    public function test_angka_memakai_titik_ribuan(): void
    {
        $this->assertSame('1.500', Format::angka(1500));
        $this->assertSame('1.234,5', Format::angka(1234.5));
    }
}
