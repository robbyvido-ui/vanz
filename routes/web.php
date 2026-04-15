<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::get('/login', function () {
    if (Auth::check()) {
        return data_get(Auth::user(), 'is_admin') ? redirect()->route('dashboard') : redirect()->route('pengajuan.index');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', [PengajuanController::class, 'handleLogin'])->name('login.handle');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [PengajuanController::class, 'handleRegister'])->name('register.handle');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::get('/settings', [DashboardController::class, 'settings'])->name('settings')->middleware('auth');

Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store')->middleware('auth');
Route::get('/pengajuan/{id}', [PengajuanController::class, 'show'])->name('pengajuan.show');
Route::post('/pengajuan/{id}/approve', [PengajuanController::class, 'approve'])->name('pengajuan.approve')->middleware('auth');
Route::post('/pengajuan/{id}/reject', [PengajuanController::class, 'reject'])->name('pengajuan.reject')->middleware('auth');

// Saran routes
Route::get('/saran', [SaranController::class, 'index'])->name('saran.index');
Route::post('/saran', [SaranController::class, 'store'])->name('saran.store')->middleware('auth');
Route::post('/saran/{id}/update-status', [SaranController::class, 'updateStatus'])->name('saran.update-status')->middleware('auth');

// Laporan routes
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store')->middleware('auth');
Route::get('/laporan/{id}', [LaporanController::class, 'show'])->name('laporan.show');
Route::post('/laporan/{id}/update-status', [LaporanController::class, 'updateStatus'])->name('laporan.update-status')->middleware('auth');
