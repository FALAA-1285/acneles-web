<?php

namespace App\Data;

/**
 * Isi halaman /tentang yang bukan data penelitian (port dari src/lib/tentang.ts).
 * Data penelitian ada di App\Data\Penelitian.
 */
final class Tentang
{
    /** @var list<array{judul: string, isi: string}> */
    public const KETERBATASAN = [
        [
            'judul' => 'Hanya tiga kelas',
            'isi' => 'Komedo, nodul, dan kista tidak dikenali. Foto dengan jenis jerawat lain bisa salah ditebak.',
        ],
        [
            'judul' => 'Papula paling sulit',
            'isi' => 'Warna dan tonjolan papula bisa samar, sehingga kadang dianggap kulit normal.',
        ],
        [
            'judul' => 'Peka terhadap cahaya',
            'isi' => 'Pencahayaan yang tidak merata atau foto yang buram dapat menurunkan ketepatan hasil.',
        ],
        [
            'judul' => 'Bukan diagnosis',
            'isi' => 'AcneLens membantu skrining awal. Keputusan perawatan tetap sebaiknya bersama dokter kulit.',
        ],
    ];

    /** @var list<string> */
    public const RENCANA = [
        'Menambah jumlah dan variasi dataset',
        'Mengendalikan variasi pencahayaan foto',
        'Mencoba kombinasi fitur lain atau deep learning ringan',
    ];

    /** @var list<array{nama: string, inisial: string, warna: string, tugas: string}> */
    public const TIM = [
        [
            'nama' => 'Ahmad Falahi',
            'inisial' => 'AF',
            'warna' => 'bg-rose',
            'tugas' => 'Dataset, rancangan dan pengembangan aplikasi, integrasi model',
        ],
        [
            'nama' => 'Amin Aziz Sudjud',
            'inisial' => 'AA',
            'warna' => 'bg-sand',
            'tugas' => 'Persiapan data, fitur SURF, penggabungan fitur, pelatihan SVM',
        ],
        [
            'nama' => 'Muhammad Faiq Nabil Saputra',
            'inisial' => 'MF',
            'warna' => 'bg-sage',
            'tugas' => 'Preprocessing, fitur HOG, evaluasi dan penyimpanan model',
        ],
    ];
}
