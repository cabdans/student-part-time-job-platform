<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\MasukController;
use App\Http\Controllers\Auth\RegistrasiEmployerController;
use App\Http\Controllers\Auth\RegistrasiMahasiswaController;
use App\Http\Controllers\Auth\VerifikasiEmailController;
use App\Http\Controllers\Employer;
use App\Http\Controllers\Mahasiswa;
use Illuminate\Support\Facades\Route;

// UMM-01 Beranda
Route::view('/', 'beranda')->name('beranda');

// UMM-02 Masuk, MHS-01 & EMP-01 Registrasi
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [MasukController::class, 'create'])->name('masuk');
    Route::post('/masuk', [MasukController::class, 'store'])->middleware('throttle:10,1')->name('masuk.store');
    Route::post('/masuk-demo', [MasukController::class, 'demo'])->name('masuk.demo');
    Route::get('/daftar/mahasiswa', [RegistrasiMahasiswaController::class, 'create'])->name('daftar.mahasiswa');
    Route::post('/daftar/mahasiswa', [RegistrasiMahasiswaController::class, 'store'])->name('daftar.mahasiswa.store');
    Route::get('/daftar/employer', [RegistrasiEmployerController::class, 'create'])->name('daftar.employer');
    Route::post('/daftar/employer', [RegistrasiEmployerController::class, 'store'])->name('daftar.employer.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [MasukController::class, 'destroy'])->name('keluar');

    // MHS-02 Verifikasi email (Mahasiswa & Employer)
    Route::get('/verifikasi-email', [VerifikasiEmailController::class, 'show'])->name('verifikasi-email.show');
    Route::post('/verifikasi-email', [VerifikasiEmailController::class, 'verify'])->middleware('throttle:10,1')->name('verifikasi-email.verify');
    Route::post('/verifikasi-email/kirim-ulang', [VerifikasiEmailController::class, 'resend'])->name('verifikasi-email.resend');

    // ---------------- Mahasiswa
    Route::middleware(['peran:mahasiswa', 'email.terverifikasi', 'akses.mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/verifikasi', [Mahasiswa\VerifikasiController::class, 'create'])->name('verifikasi.create');             // MHS-03
        Route::post('/verifikasi', [Mahasiswa\VerifikasiController::class, 'store'])->name('verifikasi.store');
        Route::get('/lowongan', [Mahasiswa\LowonganController::class, 'index'])->name('lowongan.index');                    // MHS-04
        Route::get('/lowongan/{lowongan}', [Mahasiswa\LowonganController::class, 'show'])->name('lowongan.show');          // MHS-05
        Route::get('/lowongan/{lowongan}/lamar', [Mahasiswa\LamaranController::class, 'create'])->name('lamaran.create');  // MHS-06
        Route::post('/lowongan/{lowongan}/lamar', [Mahasiswa\LamaranController::class, 'store'])->name('lamaran.store');
        Route::get('/lamaran', [Mahasiswa\LamaranController::class, 'index'])->name('lamaran.index');                      // MHS-07
        Route::get('/profil', [Mahasiswa\ProfilController::class, 'edit'])->name('profil.edit');                           // MHS-08
        Route::put('/profil', [Mahasiswa\ProfilController::class, 'update'])->name('profil.update');
        Route::get('/status', [Mahasiswa\StatusController::class, 'show'])->name('status.show');                           // MHS-09
        Route::post('/status/reverifikasi', [Mahasiswa\StatusController::class, 'reverifikasi'])->name('status.reverifikasi');
    });

    // ---------------- Employer
    Route::middleware(['peran:employer', 'email.terverifikasi', 'akses.employer'])->prefix('employer')->name('employer.')->group(function () {
        Route::get('/verifikasi', [Employer\VerifikasiController::class, 'show'])->name('verifikasi.show');                // EMP-02
        Route::post('/verifikasi', [Employer\VerifikasiController::class, 'store'])->name('verifikasi.store');
        Route::get('/dashboard', Employer\DashboardController::class)->name('dashboard');                                  // EMP-03
        Route::get('/lowongan', [Employer\LowonganController::class, 'index'])->name('lowongan.index');                     // EMP-05
        Route::get('/lowongan/buat', [Employer\LowonganController::class, 'create'])->name('lowongan.create');             // EMP-04
        Route::post('/lowongan', [Employer\LowonganController::class, 'store'])->name('lowongan.store');
        Route::get('/lowongan/{lowongan}/ubah', [Employer\LowonganController::class, 'edit'])->name('lowongan.edit');
        Route::put('/lowongan/{lowongan}', [Employer\LowonganController::class, 'update'])->name('lowongan.update');
        Route::post('/lowongan/{lowongan}/tutup', [Employer\LowonganController::class, 'tutup'])->name('lowongan.tutup');
        Route::delete('/lowongan/{lowongan}', [Employer\LowonganController::class, 'destroy'])->name('lowongan.destroy');
        Route::get('/pelamar', [Employer\PelamarController::class, 'pintasan'])->name('pelamar.pintasan');
        Route::get('/lowongan/{lowongan}/pelamar', [Employer\PelamarController::class, 'index'])->name('pelamar.index');    // EMP-06
        Route::post('/lamaran/{lamaran}/terima', [Employer\PelamarController::class, 'terima'])->name('pelamar.terima');
        Route::post('/lamaran/{lamaran}/tolak', [Employer\PelamarController::class, 'tolak'])->name('pelamar.tolak');
        Route::get('/lamaran/{lamaran}/cv', [Employer\PelamarController::class, 'cv'])->name('pelamar.cv');
    });

    // ---------------- Admin
    Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');                                               // ADM-01
        Route::get('/verifikasi', [Admin\VerifikasiController::class, 'index'])->name('verifikasi.index');                  // ADM-02
        Route::get('/verifikasi/{verifikasi}', [Admin\VerifikasiController::class, 'show'])->name('verifikasi.show');       // ADM-03
        Route::get('/verifikasi/{verifikasi}/dokumen/{jenis}', [Admin\VerifikasiController::class, 'dokumen'])->name('verifikasi.dokumen');
        Route::post('/verifikasi/{verifikasi}/keputusan', [Admin\VerifikasiController::class, 'putuskan'])->name('verifikasi.putuskan');
        Route::get('/moderasi', [Admin\ModerasiController::class, 'index'])->name('moderasi.index');                        // ADM-04
        Route::post('/moderasi/{lowongan}/setujui', [Admin\ModerasiController::class, 'setujui'])->name('moderasi.setujui');
        Route::post('/moderasi/{lowongan}/tolak', [Admin\ModerasiController::class, 'tolak'])->name('moderasi.tolak');
        Route::get('/eligibilitas', [Admin\EligibilitasController::class, 'index'])->name('eligibilitas.index');            // ADM-05
        Route::post('/eligibilitas/periode', [Admin\EligibilitasController::class, 'simpanPeriode'])->name('eligibilitas.periode');
        Route::post('/eligibilitas/cek', [Admin\EligibilitasController::class, 'cek'])->name('eligibilitas.cek');
        Route::post('/eligibilitas/{mahasiswa}/cabut', [Admin\EligibilitasController::class, 'cabut'])->name('eligibilitas.cabut');
        Route::get('/perguruan-tinggi', [Admin\PerguruanTinggiController::class, 'index'])->name('pt.index');                // ADM-06
        Route::post('/perguruan-tinggi', [Admin\PerguruanTinggiController::class, 'store'])->name('pt.store');
        Route::put('/perguruan-tinggi/{pt}', [Admin\PerguruanTinggiController::class, 'update'])->name('pt.update');
        Route::delete('/perguruan-tinggi/{pt}', [Admin\PerguruanTinggiController::class, 'destroy'])->name('pt.destroy');
    });
});
