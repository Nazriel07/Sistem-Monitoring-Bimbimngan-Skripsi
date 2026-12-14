<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\KaprodiController;
use App\Http\Controllers\KoordinatorController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — MOBKRIP (Monitoring Bimbingan Skripsi)
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.submit');
Route::get('/demo-login/{portal}', [AuthController::class, 'quickLogin'])->name('login.demo');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/master', [AdminController::class, 'index'])->name('master');
        Route::post('/master', [AdminController::class, 'store'])->name('master.store');
        Route::put('/master/{id}', [AdminController::class, 'update'])->name('master.update');
        Route::delete('/master/{id}', [AdminController::class, 'destroy'])->name('master.destroy');
        Route::post('/import/{type}', [AdminController::class, 'importExcel'])->name('import');
        Route::get('/template/{type}', [AdminController::class, 'downloadTemplate'])->name('template');
    });

    Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/pengajuan', [MahasiswaController::class, 'pengajuan'])->name('pengajuan');
        Route::post('/pengajuan', [MahasiswaController::class, 'storePengajuan'])->name('pengajuan.store');
        Route::get('/sk/{skripsiId}', [MahasiswaController::class, 'downloadSk'])->name('sk.download');

        Route::get('/jadwal', [MahasiswaController::class, 'jadwal'])->name('jadwal');
        Route::post('/booking', [MahasiswaController::class, 'storeBooking'])->name('booking.store');

        Route::get('/chat', [MahasiswaController::class, 'chat'])->name('chat');
        Route::post('/chat', [MahasiswaController::class, 'storeChat'])->name('chat.store');

        Route::get('/progres', [MahasiswaController::class, 'progres'])->name('progres');
        Route::post('/progres', [MahasiswaController::class, 'storeProgres'])->name('progres.store');
        Route::post('/revisi/{revisiId}/reply', [MahasiswaController::class, 'replyRevisi'])->name('revisi.reply');
    });

    Route::prefix('dosen')->name('dosen.')->group(function () {
        Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dashboard');
        Route::get('/perwalian', [DosenController::class, 'perwalian'])->name('perwalian');
        Route::get('/chat/{nim?}', [DosenController::class, 'chat'])->name('chat');
        Route::post('/chat/{nim}', [DosenController::class, 'storeChat'])->name('chat.store');
        Route::get('/detail/{nim?}', [DosenController::class, 'detail'])->name('detail');
        Route::get('/jadwal', [DosenController::class, 'jadwal'])->name('jadwal');
        Route::post('/detail/{nim}/revisi', [DosenController::class, 'storeRevisi'])->name('revisi.store');
        Route::post('/jadwal', [DosenController::class, 'storeJadwal'])->name('jadwal.store');
    });

    Route::prefix('koordinator')->name('koordinator.')->group(function () {
        Route::get('/penetapan', [KoordinatorController::class, 'index'])->name('penetapan');
        Route::get('/dosen-pembimbing', [KoordinatorController::class, 'dosenIndex'])->name('dosen');
        Route::get('/dosen-pembimbing/{id}', [KoordinatorController::class, 'dosenDetail'])->name('dosen.detail');
        Route::post('/penetapan/{id}/approve', [KoordinatorController::class, 'approve'])->name('penetapan.approve');
        Route::post('/penetapan/{id}/revisi', [KoordinatorController::class, 'requestRevision'])->name('penetapan.revisi');
        Route::post('/kuota/{dosenId}', [KoordinatorController::class, 'updateKuota'])->name('kuota.update');
    });

    Route::prefix('kaprodi')->name('kaprodi.')->group(function () {
        Route::get('/overview', [KaprodiController::class, 'overview'])->name('overview');
    });
});
