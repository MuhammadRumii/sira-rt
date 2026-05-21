<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\RTController;
use App\Models\Surat;
use App\Http\Controllers\ProfileController;






Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.post');

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
   Route::get('/dashboard', [UserDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('user.dashboard');
});

Route::middleware('auth')->group(function () {

    // FORM PENGAJUAN (PALING SPESIFIK)
    Route::get('/surat/pengajuan', [SuratController::class, 'create'])
        ->name('surat.pengajuan');

    Route::post('/surat/pengajuan', [SuratController::class, 'store'])
        ->name('surat.store');

    // RIWAYAT
    Route::get('/pengajuan', [SuratController::class, 'index'])
        ->name('pengajuan.index');

    // DETAIL & EDIT (DINAMIS PALING BAWAH)
    Route::get('/surat/{id}', [SuratController::class, 'show'])
        ->name('surat.show');

    Route::get('/surat/{id}/edit', [SuratController::class, 'edit'])
        ->name('surat.edit');

    Route::put('/surat/{id}', [SuratController::class, 'update'])
        ->name('surat.update');

    Route::get('/tracking', [SuratController::class, 'tracking'])
    ->name('surat.tracking')
    ->middleware('auth');


});


Route::middleware(['auth', 'rt'])
    ->prefix('rt')
    ->name('rt.')
    ->group(function () {

    // DASHBOARD RT
    Route::get('/dashboard', [RTController::class, 'dashboard'])
        ->name('dashboard');

    // DAFTAR WARGA
    Route::get('/warga', [RTController::class, 'warga'])
        ->name('warga');

    // PROSES SURAT
    Route::get('/surat', [RTController::class, 'index'])
        ->name('surat');

    Route::get('/surat/ekspor', [RTController::class, 'exportLaporan'])
        ->name('surat.ekspor');

    Route::patch('/surat/{id}/status', [RTController::class, 'updateStatus'])
        ->name('surat.status');

    // INFORMASI RT
    Route::get('/informasi', [RTController::class, 'informasi'])->name('informasi');
    Route::post('/informasi', [RTController::class, 'storeInformasi'])->name('informasi.store');
    Route::put('/informasi/{id}', [RTController::class, 'updateInformasi'])->name('informasi.update');
    Route::delete('/informasi/{id}', [RTController::class, 'destroyInformasi'])->name('informasi.destroy');

});


Route::middleware('auth')->group(function(){
    Route::get('/surat/{id}/download', [SuratController::class, 'download'])->name('surat.download');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profil.update');
});



Route::get('/', function () {
    return view('landing.index');
})->name('landing');
