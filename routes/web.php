<?php

use App\Models\SuratSpt;
use App\Models\SuratKeterangan;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RekapanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\SuratSptController;
use App\Http\Controllers\Admin\DisposisiController;
use App\Http\Controllers\Admin\SuratSppdController;
use App\Http\Controllers\Admin\SuratMasukController;
use App\Http\Controllers\Admin\SuratKeluarController;
use App\Http\Controllers\Admin\SuratTelaahController;
use App\Http\Controllers\Admin\SuratKeputusanController;

Route::get('/', function () {
    return view('beranda');
});

Route::post('/login', [LoginController::class, 'store'])->name('login');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('surat-masuk', SuratMasukController::class);
    Route::resource('surat-keluar', SuratKeluarController::class);
    Route::resource('surat-keputusan', SuratKeputusanController::class);
    Route::resource('surat-spt', SuratSptController::class);
    Route::resource('surat-sppd', SuratSppdController::class);
    Route::resource('surat-telaah', SuratTelaahController::class);
    Route::resource('pegawai', App\Http\Controllers\Admin\PegawaiController::class);

    Route::get('/rekapan', [RekapanController::class, 'index'])->name('rekapan.index');
    Route::post('/rekapan/export', [RekapanController::class, 'export'])->name('rekapan.export');

    Route::resource('surat-masuk.disposisi', DisposisiController::class)
        ->shallow() // Membuat route edit, show, update, destroy tidak nested
        ->only(['create', 'store', 'edit', 'update', 'destroy']);

    Route::get('/disposisi/{disposisi}/print', [DisposisiController::class, 'print'])
        ->name('disposisi.print');
    
    
});