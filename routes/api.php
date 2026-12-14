<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Employer\LowonganController as EmployerLowongan;
use App\Http\Controllers\Api\Employer\PelamarController;
use App\Http\Controllers\Api\Mahasiswa\LowonganController as MahasiswaLowongan;
use App\Http\Controllers\Api\PerguruanTinggiController;
use Illuminate\Support\Facades\Route;

/*
| REST API Student Part-Time Job Platform — semua URL diawali /api
| Login dulu (POST /api/login) → pakai token di header: Authorization: Bearer <token>
*/

// ---- Publik (tanpa token) ----
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/perguruan-tinggi', [PerguruanTinggiController::class, 'index']);
Route::get('/perguruan-tinggi/{pt}', [PerguruanTinggiController::class, 'show']);

// ---- Wajib token ----
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Admin — CRUD data master Perguruan Tinggi
    Route::middleware('peran:admin')->group(function () {
        Route::post('/perguruan-tinggi', [PerguruanTinggiController::class, 'store']);
        Route::put('/perguruan-tinggi/{pt}', [PerguruanTinggiController::class, 'update']);
        Route::patch('/perguruan-tinggi/{pt}', [PerguruanTinggiController::class, 'patch']);
        Route::delete('/perguruan-tinggi/{pt}', [PerguruanTinggiController::class, 'destroy']);
    });

    // Employer — kelola lowongan & pelamar
    Route::middleware('peran:employer')->prefix('employer')->group(function () {
        Route::get('/lowongan', [EmployerLowongan::class, 'index']);
        Route::post('/lowongan', [EmployerLowongan::class, 'store']);
        Route::get('/lowongan/{lowongan}', [EmployerLowongan::class, 'show']);
        Route::put('/lowongan/{lowongan}', [EmployerLowongan::class, 'update']);
        Route::patch('/lowongan/{lowongan}', [EmployerLowongan::class, 'patch']);
        Route::delete('/lowongan/{lowongan}', [EmployerLowongan::class, 'destroy']);
        Route::get('/lowongan/{lowongan}/pelamar', [PelamarController::class, 'index']);
        Route::get('/lamaran/{lamaran}', [PelamarController::class, 'show']);
        Route::patch('/lamaran/{lamaran}', [PelamarController::class, 'patch']);
    });

    // Mahasiswa — cari & lihat lowongan
    Route::middleware('peran:mahasiswa')->group(function () {
        Route::get('/lowongan', [MahasiswaLowongan::class, 'index']);
        Route::get('/lowongan/{lowongan}', [MahasiswaLowongan::class, 'show']);
    });
});
