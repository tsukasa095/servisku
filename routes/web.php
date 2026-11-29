<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ServiceRecordController;
use App\Http\Controllers\ServiceReminderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Seluruh fitur utama hanya dapat diakses
// oleh pengguna yang sudah login dan memverifikasi email.
Route::middleware(['auth', 'verified'])->group(function () {

    // Kendaraan
    Route::resource('vehicles', VehicleController::class);

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Riwayat servis
    Route::resource('service-records', ServiceRecordController::class);

    // Pengingat servis
    Route::resource('service-reminders', ServiceReminderController::class);
    Route::post(
        'service-reminders/{id}/complete',
        [ServiceReminderController::class, 'complete']
    )->name('service-reminders.complete');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // Notifikasi
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');

    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminController::class, 'index'])
        ->name('users.index');
    Route::get('/users/{user}', [AdminController::class, 'show'])
        ->name('users.show');
    Route::put('/users/{user}/role', [AdminController::class, 'updateRole'])
    ->name('users.update-role');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])
    ->name('users.destroy');
});
});

require __DIR__.'/auth.php';