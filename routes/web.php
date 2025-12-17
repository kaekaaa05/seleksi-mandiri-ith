<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UjianController;
use App\Http\Controllers\LoginPesertaController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\SeleksiMandiriController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. AKSES PUBLIK (Siapa saja bisa buka tanpa login) ---
Route::get('/', [CommonController::class, 'homepage'])->name('common.homepage');
Route::get('/register', function () { return view('register'); })->name('register');

// Login Peserta
Route::get('/login', [LoginPesertaController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginPesertaController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [LoginPesertaController::class, 'logout'])->name('logout');
Route::get('/login/sso', [LoginPesertaController::class, 'ssoHandler'])->name('login-sso');

// Pengumuman Hasil Seleksi (Harus di luar middleware 'auth' agar bisa diakses publik)
Route::get('/sm/gerbang-hasil', [SeleksiMandiriController::class, 'showGerbangHasil'])->name('sm.gerbang.hasil');
Route::post('/sm/proses-hasil', [SeleksiMandiriController::class, 'prosesHasil'])->name('sm.proses.hasil');


// --- 2. AKSES TERPROTEKSI (Wajib Login Peserta) ---
Route::middleware(['auth'])->group(function () {

    // Dashboard Seleksi Mandiri
    Route::get('/sm/dashboard', [SeleksiMandiriController::class, 'index'])->name('sm.dashboard');

    // Alur Ujian Mandiri (Hanya bisa dibuka jika sudah login)
    Route::prefix('ujian')->group(function () {
        Route::get('/petunjuk', [UjianController::class, 'petunjuk'])->name('sm.petunjuk_ujian');
        Route::get('/pra-test', [UjianController::class, 'praTest'])->name('sm.pra_test');
        Route::get('/verifikasi', [UjianController::class, 'verifikasiUjian'])->name('sm.verifikasi_ujian');
        Route::get('/utama', [UjianController::class, 'ujianUtama'])->name('sm.ujian_utama');
        Route::get('/selesai', [UjianController::class, 'ujianSelesai'])->name('sm.ujian_selesai');
    });

    // Menu Tambahan di Dashboard (Opsional jika ingin dipisahkan)
    Route::get('/sm/pembayaran', function() { return "Halaman Pembayaran"; })->name('sm.pembayaran');
    Route::get('/sm/verifikasi-data', function() { return "Halaman Verifikasi Data"; })->name('sm.verifikasi_data');
});


// --- 3. RUTE DEBUG/TESTING (Hapus jika sudah produksi) ---
Route::get('/debug/lulus', function () {
    return view('seleksi_mandiri.sm_hasil_pengumuman', [
        'status' => 'LULUS',
        'nama' => 'Debug User',
        'nomor_peserta' => '123',
        'prodi_diterima' => 'Sistem Informasi'
    ]);
});
