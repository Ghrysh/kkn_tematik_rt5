<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Warga;
use Illuminate\Support\Facades\Route;

// Warga
Route::get('/', [Warga\MasukController::class, 'form'])->name('masuk');
Route::post('/masuk', [Warga\MasukController::class, 'masuk'])->middleware('throttle:20,1')->name('masuk.kirim');
Route::post('/daftar', [Warga\MasukController::class, 'daftar'])->middleware('throttle:10,1')->name('warga.daftar');
Route::get('/m/{token}', [Warga\MasukController::class, 'token'])->middleware('throttle:20,1')->name('masuk.token');
Route::post('/keluar', [Warga\MasukController::class, 'keluar'])->name('keluar');

Route::middleware('warga')->prefix('warga')->name('warga.')->group(function () {
    Route::get('/', [Warga\BerandaController::class, 'index'])->name('beranda');
    Route::get('/kuesioner/{jenis}', [Warga\KuesionerController::class, 'form'])->whereIn('jenis', ['pre', 'post'])->name('kuesioner');
    Route::post('/kuesioner/{jenis}', [Warga\KuesionerController::class, 'simpan'])->whereIn('jenis', ['pre', 'post']);
    Route::get('/lapor', [Warga\LaporController::class, 'form'])->name('lapor');
    Route::post('/lapor', [Warga\LaporController::class, 'simpan']);
    Route::get('/riwayat', [Warga\LaporController::class, 'riwayat'])->name('riwayat');
    Route::get('/belajar', [Warga\BelajarController::class, 'index'])->name('belajar');
    Route::get('/belajar/{materi}', [Warga\BelajarController::class, 'show'])->name('belajar.materi');
    Route::post('/belajar/{materi}', [Warga\BelajarController::class, 'paham']);
});

// Mahasiswa KKN
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/masuk', [Admin\AuthController::class, 'form'])->name('masuk');
        Route::post('/masuk', [Admin\AuthController::class, 'masuk'])->middleware('throttle:10,1');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/keluar', [Admin\AuthController::class, 'keluar'])->name('keluar');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('rumah', Admin\RumahController::class)->except('show')->parameters(['rumah' => 'rumah']);

        Route::get('/keluarga/baru', [Admin\KeluargaController::class, 'create'])->name('keluarga.create');
        Route::post('/keluarga', [Admin\KeluargaController::class, 'store'])->name('keluarga.store');
        Route::get('/keluarga/{keluarga}', [Admin\KeluargaController::class, 'show'])->name('keluarga.show');
        Route::get('/keluarga/{keluarga}/ubah', [Admin\KeluargaController::class, 'edit'])->name('keluarga.edit');
        Route::put('/keluarga/{keluarga}', [Admin\KeluargaController::class, 'update'])->name('keluarga.update');
        Route::delete('/keluarga/{keluarga}', [Admin\KeluargaController::class, 'destroy'])->name('keluarga.destroy');
        Route::post('/keluarga/{keluarga}/pin', [Admin\KeluargaController::class, 'resetPin'])->name('keluarga.pin');
        Route::get('/keluarga/{keluarga}/kartu', [Admin\KartuController::class, 'satu'])->name('keluarga.kartu');
        Route::get('/kartu', [Admin\KartuController::class, 'semua'])->name('kartu');

        Route::post('/keluarga/{keluarga}/kunjungan', [Admin\KunjunganController::class, 'store'])->name('kunjungan.store');
        Route::delete('/kunjungan/{kunjungan}', [Admin\KunjunganController::class, 'destroy'])->name('kunjungan.destroy');

        Route::get('/keluarga/{keluarga}/kuesioner/{jenis}', [Admin\KuesionerController::class, 'form'])->whereIn('jenis', ['pre', 'post'])->name('keluarga.kuesioner');
        Route::post('/keluarga/{keluarga}/kuesioner/{jenis}', [Admin\KuesionerController::class, 'simpan'])->whereIn('jenis', ['pre', 'post']);
        Route::get('/kuesioner', [Admin\KuesionerController::class, 'rekap'])->name('kuesioner');

        Route::get('/keluarga/{keluarga}/lapor', [Admin\LaporanController::class, 'form'])->name('keluarga.lapor');
        Route::post('/keluarga/{keluarga}/lapor', [Admin\LaporanController::class, 'simpan']);
        Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan');
        Route::patch('/laporan/{laporan}/lldikti', [Admin\LaporanController::class, 'lldikti'])->name('laporan.lldikti');
        Route::delete('/laporan/{laporan}', [Admin\LaporanController::class, 'destroy'])->name('laporan.destroy');

        Route::post('/pengaturan/posttest', [Admin\DashboardController::class, 'posttest'])->name('pengaturan.posttest');
        Route::get('/ekspor/{jenis}', [Admin\EksporController::class, 'unduh'])->whereIn('jenis', ['keluarga', 'laporan', 'kuesioner'])->name('ekspor');
    });
});
