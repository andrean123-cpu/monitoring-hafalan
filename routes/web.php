<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    });

    // Protected Routes
    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    });
});

Route::view('/', 'welsis');
Route::view('/guru', 'welcome');


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Student Routes
Route::middleware(['auth:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
     Route::get('/dashboard', [App\Http\Controllers\SiswaDashboardController::class, 'index'])->name('dashboard');
     Route::get('/hafalan', [App\Http\Controllers\SiswaDashboardController::class, 'hafalan'])->name('hafalan');
     Route::get('/pelanggaran', [App\Http\Controllers\SiswaDashboardController::class, 'pelanggaran'])->name('pelanggaran');
        Route::get('/profile', function () {
            return view('siswa.profile'); // profil sederhana untuk guard siswa
        })->name('profile');
 });

Route::get('/siswa/login', [App\Http\Controllers\Auth\SiswaAuthController::class, 'showLoginForm'])
    ->name('siswa.login');
Route::post('/siswa/login', [App\Http\Controllers\Auth\SiswaAuthController::class, 'login']);
Route::post('/siswa/logout', [App\Http\Controllers\Auth\SiswaAuthController::class, 'logout'])
    ->name('siswa.logout');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Siswa Routes
Route::resource('siswa', App\Http\Controllers\SiswaController::class)
    ->middleware(['auth']);
Route::post('/siswa', [App\Http\Controllers\SiswaController::class, 'store'])->name('siswa.store');

// Hafalan Qur'an Routes
Route::resource('hafalan', App\Http\Controllers\HafalanController::class)
    ->middleware(['auth']);
Route::get('hafalan-pdf', [App\Http\Controllers\HafalanController::class, 'exportPDF'])
    ->name('hafalans.pdf')
    ->middleware(['auth']);
Route::get('/hafalan/pdf/{gender}', [App\Http\Controllers\HafalanController::class, 'generatePDF'])
    ->name('hafalan.pdf');

// Pelanggaran Routes
Route::resource('pelanggaran', App\Http\Controllers\PelanggaranController::class)
    ->middleware(['auth']);
Route::get('pelanggaran-pdf', [App\Http\Controllers\PelanggaranController::class, 'exportPDF'])
    ->name('pelanggarans.pdf')
    ->middleware(['auth']);
Route::get('/pelanggaran/pdf/{gender}', [App\Http\Controllers\PelanggaranController::class, 'generatePDF'])
    ->name('pelanggaran.pdf')
    ->where('gender', 'Laki-laki|Perempuan');

require __DIR__.'/auth.php';
