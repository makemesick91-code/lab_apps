<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClinicController;
use App\Http\Controllers\Admin\DoctorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (No Auth Required)
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Public Tracking (No Auth)
Route::get('/track/{orderNumber}', [TrackingController::class, 'public'])->name('tracking.public');
Route::get('/verify/{orderNumber}', [VerificationController::class, 'publicForm'])->name('verifications.public.form');
Route::post('/verify/{orderNumber}', [VerificationController::class, 'publicStore'])->name('verifications.public.store');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Password
    Route::get('/password/change', [PasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [PasswordController::class, 'change'])->name('password.update');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications');
    Route::post('/dashboard/dark-mode', [DashboardController::class, 'toggleDarkMode'])->name('dashboard.dark-mode');
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');

    // Tracking (internal)
    Route::get('/tracking', [TrackingController::class, 'search'])->name('tracking.search');
    Route::post('/tracking', [TrackingController::class, 'result'])->name('tracking.result');

    // Orders
    Route::resource('orders', OrderController::class);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('/orders/images/{image}', [OrderController::class, 'deleteImage'])->name('orders.images.delete');
    Route::get('/orders/{order}/print', [OrderController::class, 'printOrder'])->name('orders.print');

    // Shipments
    Route::resource('shipments', ShipmentController::class)->except(['destroy']);

    // Verifications
    Route::get('/verifications', [VerificationController::class, 'index'])->name('verifications.index');
    Route::get('/verifications/{verification}', [VerificationController::class, 'show'])->name('verifications.show');
    Route::get('/orders/{order}/verify', [VerificationController::class, 'showForm'])->name('verifications.form');
    Route::post('/orders/{order}/verify', [VerificationController::class, 'store'])->name('verifications.store');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');

    // Admin Routes
    Route::middleware(['role:admin,manajemen'])->prefix('admin')->name('admin.')->group(function () {
        // Clinics
        Route::resource('clinics', ClinicController::class);

        // Doctors
        Route::resource('doctors', DoctorController::class);

        // Users (Admin only)
        Route::middleware(['role:admin'])->group(function () {
            Route::resource('users', UserController::class);
            Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
        });
    });
});
