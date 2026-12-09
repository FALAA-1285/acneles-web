<?php

namespace App\Support;

/**
 * Konfigurasi backend Python — hanya dibaca di server (route /api/predict dan
 * halaman /cek), tidak pernah dikirim ke browser.
 *
 * Nilainya diambil dari config/acnelens.php (env BACKEND_API_URL). Bila kosong,
 * aplikasi berjalan dalam mode demo (hasil acak di browser).
 */
final class Backend
{
    /** Batas waktu menunggu backend sebelum dianggap tidak merespons. */
    public const BATAS_WAKTU_DETIK = 30;

    /** Alamat backend tanpa garis miring di akhir, atau null bila belum diatur. */
    public static function url(): ?string
    {
        $url = trim((string) config('acnelens.backend_api_url'));

        return $url === '' ? null : rtrim($url, '/');
    }

    public static function modeDemo(): bool
    {
        return self::url() === null;
    }
}
