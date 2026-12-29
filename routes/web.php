<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('karyawan.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');
    Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');
    Route::get('/jenis-cuti', [LeaveTypeController::class, 'index'])->name('jenis-cuti.index');
    Route::get('/jenis-cuti/create', [LeaveTypeController::class, 'create'])->name('jenis-cuti.create');
    Route::post('/jenis-cuti', [LeaveTypeController::class, 'store'])->name('jenis-cuti.store');
    Route::get('/jenis-cuti/{leaveType}/edit', [LeaveTypeController::class, 'edit'])->name('jenis-cuti.edit');
    Route::put('/jenis-cuti/{leaveType}', [LeaveTypeController::class, 'update'])->name('jenis-cuti.update');
    Route::delete('/jenis-cuti/{leaveType}', [LeaveTypeController::class, 'destroy'])->name('jenis-cuti.destroy');
    Route::get('/cuti', [ApprovalController::class, 'index'])->name('cuti.index');
    Route::patch('/cuti/{leaveRequest}/setujui', [ApprovalController::class, 'setujui'])->name('cuti.setujui');
    Route::patch('/cuti/{leaveRequest}/tolak', [ApprovalController::class, 'tolak'])->name('cuti.tolak');
});

Route::middleware(['auth', 'role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'karyawan'])->name('dashboard');
    Route::get('/cuti', [LeaveRequestController::class, 'index'])->name('cuti.index');
    Route::get('/cuti/create', [LeaveRequestController::class, 'create'])->name('cuti.create');
    Route::post('/cuti', [LeaveRequestController::class, 'store'])->name('cuti.store');
    Route::get('/cuti/{leaveRequest}/edit', [LeaveRequestController::class, 'edit'])->name('cuti.edit');
    Route::put('/cuti/{leaveRequest}', [LeaveRequestController::class, 'update'])->name('cuti.update');
    Route::delete('/cuti/{leaveRequest}', [LeaveRequestController::class, 'destroy'])->name('cuti.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
