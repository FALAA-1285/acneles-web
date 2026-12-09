<?php

namespace App\Support;

/**
 * Format angka gaya Indonesia — padanan `Number.prototype.toLocaleString("id-ID", …)`
 * yang dipakai versi Next.js.
 */
final class Format
{
    /**
     * Angka dengan koma desimal dan titik ribuan, nol di belakang koma dibuang
     * sampai tersisa `$minDesimal` digit. Contoh: angka(93.5) → "93,5", angka(92, 2) → "92,00".
     */
    public static function angka(float|int $nilai, int $minDesimal = 0, int $maksDesimal = 3): string
    {
        $maksDesimal = max($minDesimal, $maksDesimal);
        $teks = number_format($nilai, $maksDesimal, ',', '.');

        if ($maksDesimal === 0) {
            return $teks;
        }

        [$bulat, $desimal] = explode(',', $teks);
        $desimal = rtrim($desimal, '0');

        if (strlen($desimal) < $minDesimal) {
            $desimal = str_pad($desimal, $minDesimal, '0');
        }

        return $desimal === '' ? $bulat : $bulat.','.$desimal;
    }

    /** Persen gaya Indonesia, maksimal 2 desimal: 93.33 → "93,33%", 90 → "90%". */
    public static function persen(float|int $nilai): string
    {
        return self::angka($nilai, 0, 2).'%';
    }
}
