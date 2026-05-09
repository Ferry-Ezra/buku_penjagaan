<?php

use App\Http\Controllers\CutiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EselonController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\GolonganController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\PangkatController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PensiunController;
use App\Http\Controllers\SertifikatController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Pages Auth
Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::middleware(['admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pages Arsip Penjagaan
    Route::get('/cuti', [CutiController::class, 'index'])->name('cuti');
    Route::post('/cuti-store', [CutiController::class, 'store'])->name('cuti.store');
    Route::post('/cuti/{id}', [CutiController::class, 'update'])->name('cuti.update');
    Route::delete('/cuti/{id}', [CutiController::class, 'destroy'])->name('cuti.destroy');
    Route::get('/cuti/report', [CutiController::class, 'report'])->name('cuti.report');
    Route::get('/cuti/search', [CutiController::class, 'search'])->name('cuti.search');
    Route::get('/cuti/report/{eselonId}', [CutiController::class, 'reportUser'])->name('cuti.reportUser');
    Route::get('/get-golongan', [CutiController::class, 'getGolongan'])->name('getGolongan');



    Route::get('/mutasi', [MutasiController::class, 'index'])->name('mutasi');
    Route::post('/mutasi-store', [MutasiController::class, 'store'])->name('mutasi.store');
    Route::post('/mutasi/{id}', [MutasiController::class, 'update'])->name('mutasi.update');
    Route::delete('/mutasi/{id}', [MutasiController::class, 'destroy'])->name('mutasi.destroy');
    Route::get('/mutasi/report', [MutasiController::class, 'report'])->name('mutasi.report');
    Route::get('/mutasi/search', [MutasiController::class, 'search'])->name('mutasi.search');
    Route::get('/mutasi/{id}/report', [MutasiController::class, 'reportUser'])->name('mutasi.reportUser');


    Route::get('/pensiun', [PensiunController::class, 'index'])->name('pensiun');
    Route::post('/pensiun-store', [PensiunController::class, 'store'])->name('pensiun.store');
    Route::post('/pensiun/{id}', [PensiunController::class, 'update'])->name('pensiun.update');
    Route::delete('/pensiun/{id}', [PensiunController::class, 'destroy'])->name('pensiun.destroy');
    Route::get('/pensiun/report', [PensiunController::class, 'report'])->name('pensiun.report');
    Route::get('/pensiun/search', [PensiunController::class, 'search'])->name('pensiun.search');
    Route::get('/pensiun/reportUser/{id}', [PensiunController::class, 'reportUser'])->name('pensiun.reportUser');

    Route::get('/eselon', [EselonController::class, 'index'])->name('eselon');
    Route::post('/eselon-store', [EselonController::class, 'store'])->name('eselon.store');
    Route::put('/eselon/{id}', [EselonController::class, 'update'])->name('eselon.update');
    Route::delete('/eselon/{id}', [EselonController::class, 'destroy'])->name('eselon.destroy');
    Route::get('/eselon/report', [EselonController::class, 'report'])->name('eselon.report');
    Route::get('/eselon/search', [EselonController::class, 'search'])->name('eselon.search');
    Route::get('/eselon/report/{id}', [EselonController::class, 'reportUser'])->name('eselon.reportUser');
    Route::get('/eselon/golongan/{id}', [EselonController::class, 'getGolongan'])->name('eselon.getGolongan');



    Route::get('/pangkat', [PangkatController::class, 'index'])->name('pangkat');
    Route::post('/pangkat-store', [PangkatController::class, 'store'])->name('pangkat.store');
    Route::post('/pangkat/{id}', [PangkatController::class, 'update'])->name('pangkat.update');
    Route::delete('/pangkat/{id}', [PangkatController::class, 'destroy'])->name('pangkat.destroy');
    Route::get('/pangkat/report', [PangkatController::class, 'report'])->name('pangkat.report');
    Route::get('/pangkat/search', [PangkatController::class, 'search'])->name('pangkat.search');
    Route::get('/pangkat/reportUser/{id}', [PangkatController::class, 'reportUser'])->name('pangkat.reportUser');


    Route::get('/gaji', [GajiController::class, 'index'])->name('gaji');
    Route::post('/gaji-store', [GajiController::class, 'store'])->name('gaji.store');
    Route::post('/gaji/{id}', [GajiController::class, 'update'])->name('gaji.update');
    Route::delete('/gaji/{id}', [GajiController::class, 'destroy'])->name('gaji.destroy');
    Route::get('/gaji/report', [GajiController::class, 'report'])->name('gaji.report');
    Route::get('/gaji/search', [GajiController::class, 'search'])->name('gaji.search');
    Route::get('/gaji/reportUser/{id}', [GajiController::class, 'reportUser'])->name('gaji.reportUser');



});

