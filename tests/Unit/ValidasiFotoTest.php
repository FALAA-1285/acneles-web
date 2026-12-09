<?php

namespace Tests\Unit;

use App\Support\ValidasiFoto;
use PHPUnit\Framework\TestCase;

/**
 * Port bagian "jenisGambar (server, dari isi file)" dari src/lib/validasi-foto.test.ts.
 */
class ValidasiFotoTest extends TestCase
{
    public function test_mengenali_magic_bytes_jpg_png_dan_webp(): void
    {
        $this->assertSame('image/jpeg', ValidasiFoto::jenisGambar("\xFF\xD8\xFF\xE0"));
        $this->assertSame('image/png', ValidasiFoto::jenisGambar("\x89\x50\x4E\x47\x0D\x0A\x1A\x0A"));
        $this->assertSame('image/webp', ValidasiFoto::jenisGambar("RIFF\x00\x00\x00\x00WEBP"));
    }

    public function test_menolak_teks_biasa_dan_file_terlalu_pendek(): void
    {
        $this->assertNull(ValidasiFoto::jenisGambar('bukan gambar'));
        $this->assertNull(ValidasiFoto::jenisGambar("\xFF\xD8"));
        $this->assertNull(ValidasiFoto::jenisGambar(''));
        $this->assertNull(ValidasiFoto::jenisGambar('RIFF0000WAVE'));
    }

    public function test_pesan_dan_batas_sama_dengan_versi_browser(): void
    {
        $this->assertSame(5 * 1024 * 1024, ValidasiFoto::UKURAN_MAKS);
        $this->assertSame('Ukuran foto maksimal 5 MB.', ValidasiFoto::PESAN_UKURAN);
        $this->assertSame('Format foto harus JPG, PNG, atau WebP.', ValidasiFoto::PESAN_FORMAT);
    }
}
