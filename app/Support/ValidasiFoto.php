<?php

namespace App\Support;

/**
 * Aturan foto yang boleh dikirim ke /api/predict (port dari src/lib/validasi-foto.ts).
 *
 * Pemeriksaan cepat di browser ada di resources/js/lib/validasi-foto.js —
 * konstanta di kedua file harus selalu sama.
 */
final class ValidasiFoto
{
    /** @var list<string> */
    public const TIPE_FOTO = ['image/jpeg', 'image/png', 'image/webp'];

    /** @var list<string> */
    public const EKSTENSI_FOTO = ['jpg', 'jpeg', 'png', 'webp'];

    /** 5 MB. */
    public const UKURAN_MAKS = 5 * 1024 * 1024;

    public const UKURAN_MAKS_TEKS = '5 MB';

    public const PESAN_FORMAT = 'Format foto harus JPG, PNG, atau WebP.';

    public const PESAN_UKURAN = 'Ukuran foto maksimal '.self::UKURAN_MAKS_TEKS.'.';

    /**
     * Mengenali jenis gambar dari isi file (magic bytes), bukan dari nama/tipe yang
     * dikirim klien. Mengembalikan null bila bukan JPG/PNG/WebP.
     */
    public static function jenisGambar(string $isi): ?string
    {
        if (strncmp($isi, "\xFF\xD8\xFF", 3) === 0) {
            return 'image/jpeg';
        }

        if (strncmp($isi, "\x89PNG\r\n\x1A\n", 8) === 0) {
            return 'image/png';
        }

        if (strlen($isi) >= 12 && strncmp($isi, 'RIFF', 4) === 0 && substr($isi, 8, 4) === 'WEBP') {
            return 'image/webp';
        }

        return null;
    }

    /** Ekstensi file untuk tipe gambar yang sudah dikenali. */
    public static function ekstensi(string $tipe): string
    {
        return match ($tipe) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => 'webp',
        };
    }
}
