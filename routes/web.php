<?php

use App\Http\Controllers\DataJadwalController;
use App\Http\Controllers\MahasiswaDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataKrsController;
use App\Http\Controllers\DataMahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KrsController;

/*
|--------------------------------------------------------------------------
| Welcome
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
});

/*
|--------------------------------------------------------------------------
| Dashboard Redirect by Role
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])
            ->name('dashboard');

        Route::resource('mahasiswa', DataMahasiswaController::class);
        Route::get('mahasiswa/export/excel', [DataMahasiswaController::class, 'exportExcel'])
            ->name('admin.mahasiswa.excel');
        Route::get('mahasiswa/export/pdf', [DataMahasiswaController::class, 'exportPdf'])
            ->name('admin.mahasiswa.pdf');

        Route::resource('dosen', DosenController::class);
        Route::get('dosen/export/excel', [DosenController::class, 'exportExcel'])
            ->name('admin.dosen.excel');
        Route::get('dosen/export/pdf', [DosenController::class, 'exportPdf'])
            ->name('admin.dosen.pdf');

        Route::resource('matakuliah', MataKuliahController::class);
        Route::get('matakuliah/export/excel', [MataKuliahController::class, 'exportExcel'])
            ->name('matakuliah.excel');
        Route::get('matakuliah/export/pdf', [MataKuliahController::class, 'exportPdf'])
            ->name('matakuliah.pdf');

        Route::resource('jadwal', DataJadwalController::class);
        Route::get('jadwal/export/excel', [DataJadwalController::class, 'exportExcel'])
            ->name('jadwal.excel');
        Route::get('jadwal/export/pdf', [DataJadwalController::class, 'exportPdf'])
            ->name('jadwal.pdf');

        Route::resource('krs', DataKrsController::class)
            ->parameters(['krs' => 'krs']);
        Route::get('krs/export/excel', [DataKrsController::class, 'exportExcel'])
            ->name('krs.excel');
        Route::get('krs/export/pdf', [DataKrsController::class, 'exportPdf'])
            ->name('krs.pdf');
    });

/*
|--------------------------------------------------------------------------
| DOSEN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('dosen.dashboard');
        })->name('dosen.dashboard');

        Route::get('/jadwal', [JadwalController::class, 'index'])
            ->name('dosen.jadwal');
    });

/*
|--------------------------------------------------------------------------
| MAHASISWA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->group(function () {

        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])
            ->name('mahasiswa.dashboard');

        Route::get('/jadwal', [JadwalController::class, 'index'])
            ->name('mahasiswa.jadwal');

        // KRS
        Route::get('/krs',             [KrsController::class, 'index'])
            ->name('mahasiswa.krs');
        Route::post('/krs',            [KrsController::class, 'store'])
            ->name('mahasiswa.krs.store');
        Route::delete('/krs/{id}',     [KrsController::class, 'destroy'])
            ->name('mahasiswa.krs.destroy');

        // Export KRS
        Route::get('/krs/export/excel', [KrsController::class, 'exportExcel'])
            ->name('krs.export.excel');
        Route::get('/krs/export/pdf',   [KrsController::class, 'exportPdf'])
            ->name('krs.export.pdf');
    });

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';