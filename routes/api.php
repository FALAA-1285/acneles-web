<?php

use App\Http\Controllers\PredictController;
use Illuminate\Support\Facades\Route;

/*
| Rute di file ini otomatis berawalan /api dan tidak memakai session/CSRF.
*/

Route::post('/predict', PredictController::class)->name('api.predict');
