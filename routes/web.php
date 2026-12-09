<?php

use App\Http\Controllers\HalamanController;
use Illuminate\Support\Facades\Route;

Route::controller(HalamanController::class)->group(function () {
    Route::get('/', 'beranda')->name('beranda');
    Route::get('/cek', 'cek')->name('cek');
    Route::get('/jurnal', 'jurnal')->name('jurnal');
    Route::get('/jurnal/{slug}', 'artikel')->name('jurnal.artikel');
    Route::get('/tentang', 'tentang')->name('tentang');
});
