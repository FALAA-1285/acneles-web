<?php

namespace App\Support;

/**
 * Sanitasi nama file sebelum diteruskan ke backend Python, untuk mencegah path
 * traversal dan karakter berbahaya di backend upstream.
 */
final class NamaBerkas
{
    public static function sanitasi(string $namaMentah, string $tipe): string
    {
        $tanpaFolder = preg_replace('/^.*[\/\\\\]/', '', $namaMentah) ?? '';
        $bersih = preg_replace('/[^a-zA-Z0-9._-]/u', '_', $tanpaFolder)
            ?? preg_replace('/[^a-zA-Z0-9._-]/', '_', $tanpaFolder);
        $aman = preg_replace('/\.{2,}/', '.', preg_replace('/^\.+/', '', trim((string) $bersih)));

        if ($aman === null || $aman === '') {
            return 'foto_'.(int) floor(microtime(true) * 1000).'.'.ValidasiFoto::ekstensi($tipe);
        }

        return $aman;
    }
}
