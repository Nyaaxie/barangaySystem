<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NotificationController;

// ─── Public ───────────────────────────────────────────────────────────────────

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::patch('/notifications/{id}/read', function ($id) {
        auth()->user()->notifications()->findOrFail($id)->markAsRead();
        return back();
    })->name('notifications.read');

    Route::get('/notifications', [NotificationController::class, 'index'])
    ->name('notifications.index');
Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])
    ->name('notifications.markRead');
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])
    ->name('notifications.markAllRead');
    

// ─── Authenticated Resident Routes ────────────────────────────────────────────

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile (Breeze default)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Certificates
    Route::resource('certificates', CertificateController::class)
        ->only(['index', 'create', 'store', 'show']);

    // Complaints
    Route::resource('complaints', ComplaintController::class)
        ->only(['index', 'create', 'store', 'show']);

    // Appointments
    Route::resource('appointments', AppointmentController::class)
        ->only(['index', 'create', 'store', 'show']);
});

require __DIR__.'/auth.php';