<?php

use App\Http\Controllers\FrontApiController;
use Illuminate\Support\Facades\Route;

Route::post('/reload', [FrontApiController::class, 'reload'])->middleware('throttle:60,1');
Route::post('/reset-reload', [FrontApiController::class, 'resetReload'])->middleware('throttle:60,1');

Route::middleware(['throttle:600,1'])->group(function () {
    Route::post('/background', [FrontApiController::class, 'getBackground']);
    Route::post('/jadwal-imam', [FrontApiController::class, 'getJadwalImam']);
    Route::post('/petugas-jumat', [FrontApiController::class, 'getPetugasJumat']);
    Route::post('/hijri', [FrontApiController::class, 'getHijri']);
    Route::post('/general', [FrontApiController::class, 'getGeneral']);
    Route::post('/kajian', [FrontApiController::class, 'getKajian']);
    Route::post('/running-text', [FrontApiController::class, 'getRunningText']);
    Route::post('/konten-tengah', [FrontApiController::class, 'getKontenTengah']);
});
