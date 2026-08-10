<?php

use App\Http\Controllers\Api\Admin\AppController as ApiAdminAppController;
use App\Http\Controllers\Api\Admin\KopSuratController as ApiAdminKopSuratController;
use App\Http\Controllers\Api\Atasan\PengajuanController as ApiAtasanPengajuanController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Direktur\PengajuanController as ApiDirekturPengajuanController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\User\PengajuanController as ApiUserPengajuanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/apps', [ApiAdminAppController::class, 'index'])->name('apps.index');
        Route::post('/apps', [ApiAdminAppController::class, 'store'])->name('apps.store');
        Route::put('/apps/{app}', [ApiAdminAppController::class, 'update'])->name('apps.update');
        Route::delete('/apps/{app}', [ApiAdminAppController::class, 'destroy'])->name('apps.destroy');
        Route::post('/apps/{app}/sub-apps', [ApiAdminAppController::class, 'storeSubApp'])->name('apps.subapps.store');
        Route::delete('/sub-apps/{subApp}', [ApiAdminAppController::class, 'destroySubApp'])->name('subapps.destroy');
        Route::get('/kop-surat', [ApiAdminKopSuratController::class, 'show'])->name('kopsurat.show');
        Route::post('/kop-surat', [ApiAdminKopSuratController::class, 'update'])->name('kopsurat.update');
    });

    Route::prefix('user')->name('user.')->middleware('role:user')->group(function () {
        Route::get('/pengajuans', [ApiUserPengajuanController::class, 'index'])->name('pengajuans.index');
        Route::get('/pengajuans/options', [ApiUserPengajuanController::class, 'options'])->name('pengajuans.options');
        Route::post('/pengajuans', [ApiUserPengajuanController::class, 'store'])->name('pengajuans.store');
        Route::get('/pengajuans/{pengajuan}', [ApiUserPengajuanController::class, 'show'])->name('pengajuans.show');
        Route::get('/pengajuans/{pengajuan}/dokumen', [ApiUserPengajuanController::class, 'dokumen'])->name('pengajuans.dokumen');
    });

    Route::prefix('atasan')->name('atasan.')->middleware('role:atasan')->group(function () {
        Route::get('/pengajuans', [ApiAtasanPengajuanController::class, 'index'])->name('pengajuans.index');
        Route::post('/pengajuans/{pengajuan}/approve', [ApiAtasanPengajuanController::class, 'store'])->name('pengajuans.approve');
    });

    Route::prefix('direktur')->name('direktur.')->middleware('role:direktur')->group(function () {
        Route::get('/pengajuans', [ApiDirekturPengajuanController::class, 'index'])->name('pengajuans.index');
        Route::post('/pengajuans/{pengajuan}/approve', [ApiDirekturPengajuanController::class, 'store'])->name('pengajuans.approve');
    });
});
