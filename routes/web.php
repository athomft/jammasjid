<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackgroundController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\JadwalImamController;
use App\Http\Controllers\JadwalKajianController;
use App\Http\Controllers\KontenController;
use App\Http\Controllers\MasjidController;
use App\Http\Controllers\PerwaktuShalatController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PetugasJumatController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WaktuShalatSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('front.index');
Route::get('/adzan/{waktu}', [FrontController::class, 'adzan'])->where('waktu', 'subuh|dzuhur|ashar|maghrib|isya')->name('front.adzan');
Route::get('/iqomah/{waktu}', [FrontController::class, 'iqomah'])->where('waktu', 'subuh|dzuhur|ashar|maghrib|isya')->name('front.iqomah');
Route::get('/blackscreen', [FrontController::class, 'blackscreen'])->name('front.blackscreen');
Route::get('/jumat', [FrontController::class, 'petugasJumat'])->name('front.petugas-jumat');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post')->middleware('throttle:login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['admin', 'admin.role', 'reload.on-write'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::resource('petugas', PetugasController::class, ['parameters' => ['petugas' => 'petugas']])->only(['index', 'store', 'update', 'destroy']);

    Route::get('/konten-tengah', [KontenController::class, 'indexTengah'])->name('konten-tengah.index');
    Route::post('/konten-tengah', [KontenController::class, 'store'])->name('konten-tengah.store');
    Route::put('/konten-tengah/{konten}', [KontenController::class, 'update'])->name('konten-tengah.update');
    Route::delete('/konten-tengah/{konten}', [KontenController::class, 'destroy'])->name('konten-tengah.destroy');
    Route::post('/konten-tengah/{konten}/status', [KontenController::class, 'toggleStatus'])->name('konten-tengah.status');

    Route::get('/running-text', [KontenController::class, 'indexRunningText'])->name('running-text.index');
    Route::post('/running-text', [KontenController::class, 'store'])->name('running-text.store');
    Route::put('/running-text/{konten}', [KontenController::class, 'update'])->name('running-text.update');
    Route::delete('/running-text/{konten}', [KontenController::class, 'destroy'])->name('running-text.destroy');
    Route::post('/running-text/{konten}/status', [KontenController::class, 'toggleStatus'])->name('running-text.status');

    Route::get('/jadwal-imam', [JadwalImamController::class, 'index'])->name('jadwal-imam.index');

    Route::get('/jadwal-kajian', [JadwalKajianController::class, 'index'])->name('jadwal-kajian.index');
    Route::post('/jadwal-kajian', [JadwalKajianController::class, 'store'])->name('jadwal-kajian.store');
    Route::put('/jadwal-kajian/{jadwalKajian}', [JadwalKajianController::class, 'update'])->name('jadwal-kajian.update');
    Route::delete('/jadwal-kajian/{jadwalKajian}', [JadwalKajianController::class, 'destroy'])->name('jadwal-kajian.destroy');

    Route::get('/petugas-jumat', [PetugasJumatController::class, 'index'])->name('petugas-jumat.index');
    Route::post('/petugas-jumat', [PetugasJumatController::class, 'store'])->name('petugas-jumat.store');
    Route::put('/petugas-jumat/{petugasJumat}', [PetugasJumatController::class, 'update'])->name('petugas-jumat.update');
    Route::delete('/petugas-jumat/{petugasJumat}', [PetugasJumatController::class, 'destroy'])->name('petugas-jumat.destroy');

    Route::prefix('pengaturan')->name('pengaturan.')->group(function () {
        Route::get('/masjid', [MasjidController::class, 'index'])->name('masjid');
        Route::post('/masjid', [MasjidController::class, 'update'])->name('masjid.update');

        Route::get('/waktu-shalat', [WaktuShalatSettingController::class, 'index'])->name('waktu-shalat');
        Route::post('/waktu-shalat', [WaktuShalatSettingController::class, 'update'])->name('waktu-shalat.update');

        Route::get('/perwaktu-shalat', [PerwaktuShalatController::class, 'index'])->name('perwaktu-shalat');
        Route::get('/perwaktu-shalat/{perwaktuShalat}/edit', [PerwaktuShalatController::class, 'edit'])->name('perwaktu-shalat.edit');
        Route::post('/perwaktu-shalat/{perwaktuShalat}', [PerwaktuShalatController::class, 'update'])->name('perwaktu-shalat.update');

        Route::get('/general', [GeneralController::class, 'index'])->name('general');
        Route::post('/general/{generalSetting}/status', [GeneralController::class, 'toggleStatus'])->name('general.status');

        Route::get('/background/{tipe?}', [BackgroundController::class, 'index'])->name('background');
        Route::post('/background', [BackgroundController::class, 'store'])->name('background.store');
        Route::delete('/background/{background}', [BackgroundController::class, 'destroy'])->name('background.destroy');
        Route::post('/background/{background}/status', [BackgroundController::class, 'toggleStatus'])->name('background.status');
    });
});
