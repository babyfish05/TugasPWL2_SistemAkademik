<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KrsController;

Route::get('/', function () {
    return view('welcome');
});

// DOSEN
Route::get('/dosen/create', [DosenController::class, 'create']);
Route::post('/dosen/store', [DosenController::class, 'store']);

// MATAKULIAH
Route::get('/matakuliah/create', [MatakuliahController::class, 'create']);
Route::post('/matakuliah/store', [MatakuliahController::class, 'store']);

// MAHASISWA
Route::get('/mahasiswa/create', [MahasiswaController::class, 'create']);
Route::post('/mahasiswa/store', [MahasiswaController::class, 'store']);

// JADWAL
Route::get('/jadwal/create', [JadwalController::class, 'create']);
Route::post('/jadwal/store', [JadwalController::class, 'store']);

// KRS
Route::get('/krs/create', [KrsController::class, 'create']);
Route::post('/krs/store', [KrsController::class, 'store']);