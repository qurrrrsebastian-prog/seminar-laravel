<?php

use App\Control\Controller\AdminAbsensiController;
use App\Control\Controller\AdminAuthController;
use App\Control\Controller\AdminDashboardController;
use App\Control\Controller\AdminPendaftaranController;
use App\Control\Controller\AdminSeminarController;
use App\Control\Controller\AdminSertifikatController;
use App\Control\Controller\AdminTiketController;
use App\Control\Controller\AuthController;
use App\Control\Controller\HomeController;
use App\Control\Controller\PendaftaranController;
use App\Control\Controller\SeminarController;
use App\Control\Controller\SertifikatUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/seminar/{id}', [SeminarController::class, 'show'])->whereNumber('id')->name('seminar.show');

Route::get('/login', [AuthController::class, 'loginForm'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:login']);
Route::get('/register', [AuthController::class, 'registerForm'])->middleware('guest')->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');

/*
|--------------------------------------------------------------------------
| MAHASISWA (auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/daftar/{id}', [SeminarController::class, 'daftarForm'])->whereNumber('id')->name('seminar.daftar');
    Route::post('/daftar/{id}', [SeminarController::class, 'storeDaftar'])->whereNumber('id')->name('seminar.daftar.store');
    Route::get('/riwayat', [PendaftaranController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/{id}', [PendaftaranController::class, 'detail'])->whereNumber('id')->name('riwayat.detail');
    Route::get('/tiket/{id}', [PendaftaranController::class, 'tiket'])->whereNumber('id')->name('riwayat.tiket');
    Route::get('/sertifikat', [SertifikatUserController::class, 'index'])->name('sertifikat.index');
    Route::get('/sertifikat/{id}/download', [SertifikatUserController::class, 'download'])->whereNumber('id')->name('sertifikat.download');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL (admin.auth)
|--------------------------------------------------------------------------
*/
Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('seminar', AdminSeminarController::class)->names('admin.seminar');

    Route::get('/pendaftaran', [AdminPendaftaranController::class, 'index'])->name('admin.pendaftaran.index');
    Route::post('/pendaftaran/{id}/konfirmasi', [AdminPendaftaranController::class, 'konfirmasi'])->whereNumber('id')->name('admin.pendaftaran.konfirmasi');
    Route::post('/pendaftaran/{id}/tolak', [AdminPendaftaranController::class, 'tolak'])->whereNumber('id')->name('admin.pendaftaran.tolak');
    Route::get('/pendaftaran/{id}', [AdminPendaftaranController::class, 'detail'])->whereNumber('id')->name('admin.pendaftaran.detail');

    Route::get('/cek-tiket', [AdminTiketController::class, 'cekForm'])->name('admin.tiket.cek');
    Route::post('/cek-tiket', [AdminTiketController::class, 'cek'])->name('admin.tiket.cek.post');

    Route::get('/absensi', [AdminAbsensiController::class, 'index'])->name('admin.absensi.index');
    Route::post('/absensi/simpan', [AdminAbsensiController::class, 'simpan'])->name('admin.absensi.simpan');
    Route::get('/absensi/{seminar_id}', [AdminAbsensiController::class, 'index'])->whereNumber('seminar_id')->name('admin.absensi.peserta');

    Route::get('/sertifikat', [AdminSertifikatController::class, 'index'])->name('admin.sertifikat.index');
    Route::post('/sertifikat/{pendaftaran_id}/terbitkan', [AdminSertifikatController::class, 'terbitkan'])->whereNumber('pendaftaran_id')->name('admin.sertifikat.terbitkan');
    Route::get('/sertifikat/{seminar_id}', [AdminSertifikatController::class, 'index'])->whereNumber('seminar_id')->name('admin.sertifikat.peserta');
});
