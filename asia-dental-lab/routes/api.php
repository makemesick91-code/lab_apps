<?php

use App\Http\Controllers\Api\OrderApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API - Tracking
Route::get('/orders/{orderNumber}', [OrderApiController::class, 'show']);

// Authenticated API
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/orders', [OrderApiController::class, 'index']);
    Route::get('/stats', [OrderApiController::class, 'stats']);
    Route::get('/clinics/{clinicId}/doctors', [OrderApiController::class, 'getDoctorsByClinic']);
});
