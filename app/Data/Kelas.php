<?php

namespace App\Data;

/**
 * Nama, warna, dan deskripsi tiap kelas (port dari src/lib/kelas.ts).
 *
 * Urutan & id kelas juga dipakai JavaScript di resources/js/lib/kelas.js —
 * keduanya harus selalu sama.
 */
final class Kelas
{
    /** @var list<string> */
    public const URUTAN = ['papula', 'pustula', 'non_acne'];

    /**
     * @var array<string, array{nama: string, label: int, warna: string, ringkas: string, detail: string}>
     */
    public const DATA = [
        'papula' => [
            'nama' => 'Papula',
            'label' => 1,
            'warna' => 'bg-rose',
            'ringkas' => 'Benjolan kecil yang meradang, padat, dan kemerahan, tanpa nanah.',
            'detail' => 'Benjolan kecil yang meradang, padat, dan kemerahan, tanpa nanah. Kelas ini paling sering tertukar dengan kulit normal karena warna dan tonjolannya bisa samar.',
        ],
        'pustula' => [
            'nama' => 'Pustula',
            'label' => 2,
            'warna' => 'bg-sand',
            'ringkas' => 'Benjolan meradang dengan ujung berisi nanah putih atau kekuningan.',
            'detail' => 'Benjolan meradang dengan ujung berisi nanah putih atau kekuningan, biasanya dikelilingi kulit kemerahan.',
        ],
        'non_acne' => [
            'nama' => 'Kulit normal',
            'label' => 0,
            'warna' => 'bg-sage',
            'ringkas' => 'Tidak ada lesi jerawat yang meradang pada area yang difoto.',
            'detail' => 'Tidak ada lesi jerawat yang meradang pada area yang difoto. Pori dan tekstur kulit tetap terlihat seperti biasa.',
        ],
    ];
}
