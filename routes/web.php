<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\ProfilSekolahController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\GuruAreaController;
use App\Http\Controllers\SiswaAreaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');

Route::middleware(['cek.login'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('cek.role:admin')
        ->name('dashboard.admin');

    Route::get('/dashboard/guru', [DashboardController::class, 'guru'])
        ->middleware('cek.role:guru')
        ->name('dashboard.guru');

    Route::get('/dashboard/siswa', [DashboardController::class, 'siswa'])
        ->middleware('cek.role:siswa')
        ->name('dashboard.siswa');

    /*
    |--------------------------------------------------------------------------
    | Area Guru
    |--------------------------------------------------------------------------
    */
    Route::middleware(['cek.role:guru'])->group(function () {
        Route::get('/jadwal-mengajar', [GuruAreaController::class, 'jadwalMengajar'])
            ->name('guru.jadwal');

        Route::get('/data-siswa', [GuruAreaController::class, 'dataSiswa'])
            ->name('guru.siswa');

        Route::get('/data-siswa/{id}', [GuruAreaController::class, 'detailSiswa'])
            ->name('guru.siswa.show');
    });

    /*
    |--------------------------------------------------------------------------
    | Area Siswa
    |--------------------------------------------------------------------------
    */
    Route::middleware(['cek.role:siswa'])->group(function () {
        Route::get('/jadwal-pelajaran', [SiswaAreaController::class, 'jadwalPelajaran'])
            ->name('siswa.jadwal');
    });

    /*
    |--------------------------------------------------------------------------
    | Profil Sekolah
    |--------------------------------------------------------------------------
    */
    Route::get('/profil-sekolah', [ProfilSekolahController::class, 'index'])
        ->middleware('cek.role:admin,guru,siswa')
        ->name('profil.index');

    Route::get('/profil-sekolah/edit', [ProfilSekolahController::class, 'edit'])
        ->middleware('cek.role:admin')
        ->name('profil.edit');

    Route::put('/profil-sekolah', [ProfilSekolahController::class, 'update'])
        ->middleware('cek.role:admin')
        ->name('profil.update');

    /*
    |--------------------------------------------------------------------------
    | Informasi
    |--------------------------------------------------------------------------
    */
    Route::resource('/informasi', InformasiController::class)
        ->middleware('cek.role:admin,guru,siswa');

    /*
    |--------------------------------------------------------------------------
    | Absensi
    |--------------------------------------------------------------------------
    */
    Route::get('/absensi', [AbsensiController::class, 'index'])
        ->middleware('cek.role:admin,guru,siswa')
        ->name('absensi.index');

    Route::get('/absensi/input', [AbsensiController::class, 'create'])
        ->middleware('cek.role:admin,guru')
        ->name('absensi.create');

    Route::post('/absensi/input', [AbsensiController::class, 'store'])
        ->middleware('cek.role:admin,guru')
        ->name('absensi.store');

    Route::get('/absensi-saya', [AbsensiController::class, 'saya'])
        ->middleware('cek.role:siswa')
        ->name('absensi.saya');

    Route::get('/absensi/{id}', [AbsensiController::class, 'show'])
        ->middleware('cek.role:admin,guru,siswa')
        ->name('absensi.show');

    Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])
        ->middleware('cek.role:admin')
        ->name('absensi.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    */
    Route::middleware(['cek.role:admin'])->group(function () {
        Route::resource('/guru', GuruController::class);
        Route::resource('/siswa', SiswaController::class);
        Route::resource('/kelas', KelasController::class);
        Route::resource('/mapel', MapelController::class);

        Route::get('/jadwal/mingguan', [JadwalController::class, 'mingguan'])
            ->name('jadwal.mingguan');

        Route::resource('/jadwal', JadwalController::class);

        Route::patch('/tahun-ajaran/{id}/aktifkan', [TahunAjaranController::class, 'aktifkan'])
            ->name('tahun-ajaran.aktifkan');

        Route::resource('/tahun-ajaran', TahunAjaranController::class);

        Route::patch('/akun/{id}/status', [AkunController::class, 'toggleStatus'])
            ->name('akun.status');

        Route::get('/akun/{id}/reset-password', [AkunController::class, 'resetPasswordForm'])
            ->name('akun.reset-password.form');

        Route::put('/akun/{id}/reset-password', [AkunController::class, 'resetPassword'])
            ->name('akun.reset-password');

        Route::resource('/akun', AkunController::class);
    });
});