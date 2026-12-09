<?php

namespace Tests\Unit;

use App\Support\NamaBerkas;
use PHPUnit\Framework\TestCase;

/**
 * Port bagian "sanitasiNamaBerkas" dari src/app/api/predict/route.test.ts.
 */
class NamaBerkasTest extends TestCase
{
    public function test_membersihkan_path_traversal_dan_karakter_ilegal(): void
    {
        $this->assertSame('passwd.jpg', NamaBerkas::sanitasi('../../etc/passwd.jpg', 'image/jpeg'));
        $this->assertSame('foto_script_.png', NamaBerkas::sanitasi('..\\..\\foto<script>.png', 'image/png'));
        $this->assertSame('foto_normal_12.webp', NamaBerkas::sanitasi('foto normal_12.webp', 'image/webp'));
    }

    public function test_mengganti_nama_anonim_bila_nama_kosong_atau_hanya_titik(): void
    {
        $this->assertMatchesRegularExpression('/^foto_\d+\.jpg$/', NamaBerkas::sanitasi('', 'image/jpeg'));
        $this->assertMatchesRegularExpression('/^foto_\d+\.png$/', NamaBerkas::sanitasi('...', 'image/png'));
        $this->assertMatchesRegularExpression('/^foto_\d+\.webp$/', NamaBerkas::sanitasi('/', 'image/webp'));
    }
}
