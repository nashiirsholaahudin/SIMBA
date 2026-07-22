<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'check.active'])->group(function () {
    Route::get('/dashboard', [AbsensiController::class, 'index'])->name('dashboard');
    
    // Rute Peserta
    Route::middleware('role:peserta')->group(function () {
        Route::get('/riwayat', [AbsensiController::class, 'history'])->name('absensi.history');
        Route::post('/clock-in', [AbsensiController::class, 'clockIn'])->name('absensi.clock_in');
        Route::post('/clock-out', [AbsensiController::class, 'clockOut'])->name('absensi.clock_out');
        Route::post('/request-leave', [AbsensiController::class, 'requestLeave'])->name('absensi.leave');
    });

    // Rute Pembimbing
    Route::middleware('role:pembimbing')->group(function () {
        Route::get('/pembimbing/izin', [AbsensiController::class, 'indexIzin'])->name('pembimbing.izin');
        Route::get('/pembimbing/kehadiran', [AbsensiController::class, 'indexAttendance'])->name('pembimbing.absensi');
        Route::post('/verify-izin/{id}', [AbsensiController::class, 'verifyIzin'])->name('pembimbing.verify_izin');
        Route::post('/pembimbing/reject-absensi/{id}', [AbsensiController::class, 'rejectAbsensi'])->name('pembimbing.reject_absensi');
    });

    // Rute Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/settings', [AbsensiController::class, 'indexConfig'])->name('admin.settings');
        Route::post('/admin/location', [AbsensiController::class, 'updateLocation'])->name('admin.update_location');
        Route::post('/admin/work-hours', [AbsensiController::class, 'updateWorkHours'])->name('admin.update_work_hours');

        Route::get('/admin/pembimbing', [AdminController::class, 'indexPembimbing'])->name('admin.pembimbing.index');
        Route::post('/admin/pembimbing', [AdminController::class, 'storePembimbing'])->name('admin.pembimbing.store');
        Route::put('/admin/pembimbing/{id}', [AdminController::class, 'updatePembimbing'])->name('admin.pembimbing.update');
        Route::delete('/admin/pembimbing/{id}', [AdminController::class, 'destroyPembimbing'])->name('admin.pembimbing.destroy');

        Route::get('/admin/peserta', [AdminController::class, 'indexPeserta'])->name('admin.peserta.index');
        Route::post('/admin/peserta', [AdminController::class, 'storePeserta'])->name('admin.peserta.store');
        Route::put('/admin/peserta/{id}', [AdminController::class, 'updatePeserta'])->name('admin.peserta.update');
        Route::delete('/admin/peserta/{id}', [AdminController::class, 'destroyPeserta'])->name('admin.peserta.destroy');
        Route::post('/admin/peserta/{id}/toggle-status', [AdminController::class, 'toggleStatus'])->name('admin.peserta.toggle_status');

        Route::get('/admin/recap', [AdminController::class, 'indexRecap'])->name('admin.recap.index');
    });

    // Rute Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
