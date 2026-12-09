<?php

namespace App\Data;

/**
 * SEMUA gambar situs dikumpulkan di sini (port dari src/lib/gambar.ts).
 *
 * Foto di /public/img berasal dari Unsplash (Unsplash License) dan Pexels (Pexels
 * License) — keduanya boleh dipakai gratis. Daftar sumbernya ada di
 * /public/img/SUMBER.md. Hero beranda & ikon masih file lama.
 */
final class Gambar
{
    /** Hero beranda — sengaja tidak diubah. */
    public const HERO_VIDEO = '/hero.mp4';

    public const HERO_VIDEO_MOBILE = '/hero-m.mp4';

    public const HERO_POSTER = '/hero-poster.jpg';

    public const HERO_POSTER_MOBILE = '/hero-poster-m.jpg';

    /** Section "Pendekatan". */
    public const DAUN = '/leaf.png';

    public const PENDEKATAN_UTAMA = '/img/pendekatan-utama.jpg';

    public const PENDEKATAN_KECIL = '/img/pendekatan-kecil.jpg';

    /**
     * Section "Kelas" — gambar utama.
     * Dari truekindskincare.com (explore-2.jpg) — BUKAN lisensi bebas, lihat SUMBER.md.
     * Foto lama: "/img/kelas-sorotan.jpg".
     */
    public const KELAS_SOROTAN = '/img/kelas-sorotan-2.jpg';

    /**
     * Kartu kelas: gambar ke-2 muncul saat hover.
     * - papula: gambar ke-2 = wajah utuh (dulu close-up: kelas-papula-2.jpg)
     * - pustula: model berbeda dari papula. Foto lama: kelas-pustula-1.jpg / kelas-pustula-2.jpg
     *
     * @var array<string, array{0: string, 1: string}>
     */
    public const KELAS = [
        'non_acne' => ['/img/kelas-normal-1.jpg', '/img/kelas-normal-2.jpg'],
        'papula' => ['/img/kelas-papula-1.jpg', '/img/kelas-papula-wajah.jpg'],
        'pustula' => ['/img/kelas-pustula-dekat.jpg', '/img/kelas-pustula-utuh.jpg'],
    ];

    /**
     * Section "Tahapan" — foto di dalam bentuk oval.
     * Dari truekindskincare.com (ingredients-clip.jpg) — BUKAN lisensi bebas, lihat SUMBER.md.
     * Foto lama: "/img/proses-sorotan.jpg".
     */
    public const PROSES_SOROTAN = '/img/proses-sorotan-2.jpg';

    public const TEKSTUR = '/img/tekstur.jpg';

    public const ETOS = '/img/etos.jpg';

    public const METODE = '/img/metode.jpg';

    public const AJAKAN = '/img/ajakan.jpg';

    /** @var list<string> */
    public const JURNAL = ['/img/panduan-1.jpg', '/img/panduan-2.jpg', '/img/panduan-3.jpg'];

    public const FOOTER = '/img/footer.jpg';

    /** Halaman cek kulit. */
    public const CEK_BANNER = '/img/cek-banner.jpg';

    /** @var array{dekat: string, cahaya: string, bersih: string} */
    public const CEK_TIPS = [
        'dekat' => '/img/cek-tips-dekat.jpg',
        'cahaya' => '/img/cek-tips-cahaya.jpg',
        'bersih' => '/img/cek-tips-bersih.jpg',
    ];

    /**
     * Halaman tentang (Pexels, lihat SUMBER.md).
     *
     * @var array{hero: string, cermin: string, tekstur: string, riset: string}
     */
    public const TENTANG = [
        'hero' => '/img/tentang-hero.jpg',
        'cermin' => '/img/tentang-cermin.jpg',
        'tekstur' => '/img/tentang-tekstur.jpg',
        'riset' => '/img/tentang-riset.jpg',
    ];

    /** @var array{surf: string, transparan: string, hog: string, svm: string, akurasi: string, hasil: string} */
    public const IKON = [
        'surf' => '/icon-clean-beyond-reproach.svg',
        'transparan' => '/icon-radical-transparency.svg',
        'hog' => '/icon-potent-multi-tasking.svg',
        'svm' => '/icon-conscious-responsible.svg',
        'akurasi' => '/icon-highest-standards.svg',
        'hasil' => '/icon-real-results.svg',
    ];
}
