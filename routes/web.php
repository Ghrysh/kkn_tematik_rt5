<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Warga;
use Illuminate\Support\Facades\Route;

// Warga RW 04 Kelurahan Nyengseret (daftar sekali, login permanen per perangkat)
Route::get('/', [Warga\MasukController::class, 'form'])->name('masuk');
Route::post('/daftar', [Warga\MasukController::class, 'daftar'])->middleware('throttle:15,1')->name('warga.daftar');
Route::get('/m/{token}', [Warga\MasukController::class, 'token'])->middleware('throttle:30,1')->name('masuk.token');
Route::post('/keluar', [Warga\MasukController::class, 'keluar'])->name('keluar');

Route::middleware('warga')->prefix('warga')->name('warga.')->group(function () {
    Route::get('/', [Warga\BerandaController::class, 'index'])->name('beranda');
    Route::get('/belajar', [Warga\BelajarController::class, 'index'])->name('belajar');
    Route::get('/belajar/{materi}', [Warga\BelajarController::class, 'show'])->name('belajar.materi');
    Route::post('/belajar/{materi}', [Warga\BelajarController::class, 'paham']);
    Route::get('/permainan', [Warga\PermainanController::class, 'index'])->name('permainan');
    Route::post('/permainan', [Warga\PermainanController::class, 'simpanSkor'])->name('permainan.skor');
    Route::get('/kuesioner/{jenis}', [Warga\KuesionerController::class, 'form'])->whereIn('jenis', ['pre', 'post'])->name('kuesioner');
    Route::post('/kuesioner/{jenis}', [Warga\KuesionerController::class, 'simpan'])->whereIn('jenis', ['pre', 'post']);
});

// Login Mahasiswa KKN di /mahasiswa/login
Route::middleware('guest')->group(function () {
    Route::get('/mahasiswa/login', [Admin\AuthController::class, 'form'])->name('admin.masuk');
    Route::post('/mahasiswa/login', [Admin\AuthController::class, 'masuk'])->middleware('throttle:10,1');
    Route::redirect('/admin/masuk', '/mahasiswa/login');
});

// Panel Mahasiswa KKN RW 04
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::post('/keluar', [Admin\AuthController::class, 'keluar'])->name('keluar');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('rumah', Admin\RumahController::class)->only(['index', 'edit', 'update', 'destroy'])->parameters(['rumah' => 'rumah']);

        Route::get('/keluarga/{keluarga}', [Admin\KeluargaController::class, 'show'])->name('keluarga.show');
        Route::get('/keluarga/{keluarga}/ubah', [Admin\KeluargaController::class, 'edit'])->name('keluarga.edit');
        Route::put('/keluarga/{keluarga}', [Admin\KeluargaController::class, 'update'])->name('keluarga.update');
        Route::delete('/keluarga/{keluarga}', [Admin\KeluargaController::class, 'destroy'])->name('keluarga.destroy');

        Route::post('/keluarga/{keluarga}/kunjungan', [Admin\KunjunganController::class, 'store'])->name('kunjungan.store');
        Route::delete('/kunjungan/{kunjungan}', [Admin\KunjunganController::class, 'destroy'])->name('kunjungan.destroy');

        Route::get('/keluarga/{keluarga}/kuesioner/{jenis}', [Admin\KuesionerController::class, 'form'])->whereIn('jenis', ['pre', 'post'])->name('keluarga.kuesioner');
        Route::post('/keluarga/{keluarga}/kuesioner/{jenis}', [Admin\KuesionerController::class, 'simpan'])->whereIn('jenis', ['pre', 'post']);
        Route::get('/kuesioner', [Admin\KuesionerController::class, 'rekap'])->name('kuesioner');

        Route::post('/pengaturan/posttest', [Admin\DashboardController::class, 'posttest'])->name('pengaturan.posttest');
        Route::get('/ekspor/{jenis}', [Admin\EksporController::class, 'unduh'])->whereIn('jenis', ['keluarga', 'kuesioner'])->name('ekspor');
    });
});
