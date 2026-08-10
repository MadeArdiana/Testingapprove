<?php

use App\Http\Controllers\Admin\AppController as AdminAppController;
use App\Http\Controllers\Admin\KopSuratController;
use App\Http\Controllers\Atasan\PengajuanController as AtasanPengajuanController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Direktur\PengajuanController as DirekturPengajuanController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\PengajuanController as UserPengajuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/dokumen/pengajuan/{pengajuan}', [DokumenController::class, 'show'])->name('pengajuan.dokumen');
});

Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserPengajuanController::class, 'index'])->name('dashboard');
    Route::get('/pengajuan/create', [UserPengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [UserPengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{pengajuan}', [UserPengajuanController::class, 'show'])->name('pengajuan.show');
});

Route::middleware(['auth', 'role:atasan'])->prefix('atasan')->name('atasan.')->group(function () {
    Route::get('/dashboard', [AtasanPengajuanController::class, 'index'])->name('dashboard');
    Route::post('/pengajuan/{pengajuan}/approve', [AtasanPengajuanController::class, 'store'])->name('pengajuan.approve');
});

Route::middleware(['auth', 'role:direktur'])->prefix('direktur')->name('direktur.')->group(function () {
    Route::get('/dashboard', [DirekturPengajuanController::class, 'index'])->name('dashboard');
    Route::post('/pengajuan/{pengajuan}/approve', [DirekturPengajuanController::class, 'store'])->name('pengajuan.approve');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminAppController::class, 'index'])->name('dashboard');
    Route::get('/kop-surat', [KopSuratController::class, 'edit'])->name('kopsurat.edit');
    Route::post('/kop-surat', [KopSuratController::class, 'update'])->name('kopsurat.update');
    Route::resource('apps', AdminAppController::class)->except(['show']);
    Route::post('/apps/{app}/sub-apps', [AdminAppController::class, 'storeSubApp'])->name('apps.subapps.store');
    Route::delete('/sub-apps/{subApp}', [AdminAppController::class, 'destroySubApp'])->name('subapps.destroy');
});
