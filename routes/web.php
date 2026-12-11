<?php

use App\Http\Controllers\MonitoringController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — SIMBIRA UPI (Sistem Monitoring Bimbingan Skripsi)
|--------------------------------------------------------------------------
*/

Route::get('/', [MonitoringController::class, 'login'])->name('login');
Route::post('/login', [MonitoringController::class, 'authenticate'])->name('login.submit');

Route::get('/profil', [MonitoringController::class, 'editProfile'])->name('profil.edit');

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/pengajuan', [MonitoringController::class, 'mahasiswaPengajuan'])->name('pengajuan');
    Route::get('/jadwal', [MonitoringController::class, 'mahasiswaJadwal'])->name('jadwal');
    Route::get('/progres', [MonitoringController::class, 'mahasiswaProgres'])->name('progres');
});

Route::prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [MonitoringController::class, 'dosenDashboard'])->name('dashboard');
    Route::get('/detail/{nim?}', [MonitoringController::class, 'dosenDetail'])->name('detail');
});

Route::prefix('koordinator')->name('koordinator.')->group(function () {
    Route::get('/penetapan', [MonitoringController::class, 'koordinatorPenetapan'])->name('penetapan');
});

Route::prefix('kaprodi')->name('kaprodi.')->group(function () {
    Route::get('/overview', [MonitoringController::class, 'kaprodiOverview'])->name('overview');
});
