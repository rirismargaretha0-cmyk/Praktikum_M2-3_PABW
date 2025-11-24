<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiketController; 

Route::get('/pesan-tiket', [TiketController::class, 'formPesan']);

Route::post('/proses-pesan', [TiketController::class, 'prosesPesan']);