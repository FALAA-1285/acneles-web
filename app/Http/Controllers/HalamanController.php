<?php

namespace App\Http\Controllers;

use App\Data\Jurnal;
use App\Support\Backend;
use Illuminate\View\View;

/**
 * Halaman-halaman situs. Isinya statis (lihat folder app/Data), jadi controller
 * ini hanya memilih view dan mengoper data yang diperlukan.
 */
class HalamanController extends Controller
{
    public function beranda(): View
    {
        return view('beranda');
    }

    /**
     * Mode demo diputuskan di server, dari konfigurasi yang sama dengan /api/predict.
     */
    public function cek(): View
    {
        return view('cek', ['demo' => Backend::modeDemo()]);
    }

    public function jurnal(): View
    {
        return view('jurnal.index', ['daftar' => Jurnal::SEMUA]);
    }

    public function artikel(string $slug): View
    {
        $artikel = Jurnal::cari($slug);

        abort_if($artikel === null, 404);

        return view('jurnal.artikel', [
            'a' => $artikel,
            'berikutnya' => Jurnal::berikutnya($slug),
        ]);
    }

    public function tentang(): View
    {
        return view('tentang');
    }
}
