<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Admin\BantuanController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\TicketingController as AdminTicketingController;
use App\Http\Controllers\Customer\TicketingController as CustomerTicketingController;
use App\Http\Controllers\Customer\UmkmController;
use Illuminate\Support\Facades\Route;

// ==========================================
// AUTH - Admin & Surveyor
// ==========================================
Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
        Route::get('me', [AdminAuthController::class, 'me']);
    });
});

// ==========================================
// AUTH - Customer
// ==========================================
Route::prefix('customer')->group(function () {
    Route::post('login', [CustomerAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [CustomerAuthController::class, 'logout']);
        Route::get('me', [CustomerAuthController::class, 'me']);
    });
});

// ==========================================
// PROTECTED ROUTES
// ==========================================
Route::middleware('auth:sanctum')->group(function () {

    // --- Hanya Admin ---
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('customers', CustomerController::class);
        Route::apiResource('bantuan', BantuanController::class);
        Route::post('ticketings/{ticketing}/assign-surveyor', [AdminTicketingController::class, 'assignSurveyor']);
        Route::post('ticketings/{ticketing}/cairkan', [AdminTicketingController::class, 'cairkan']);
        Route::delete('ticketings/{ticketing}', [AdminTicketingController::class, 'destroy']);
    });

    // --- Admin & Surveyor ---
    Route::middleware('role:admin,surveyor')->group(function () {
        Route::get('ticketings', [AdminTicketingController::class, 'index']);
        Route::get('ticketings/{ticketing}', [AdminTicketingController::class, 'show']);
        Route::get('umkm', [UmkmController::class, 'index']);
        Route::get('umkm/{umkm}', [UmkmController::class, 'show']);
        Route::post('ticketings/{ticketing}/submit-survey', [AdminTicketingController::class, 'submitSurvey']);
    });

    // --- Customer ---
    Route::middleware('role:customer')->group(function () {
        Route::apiResource('umkm', UmkmController::class)->except('index');
        Route::post('ticketings', [CustomerTicketingController::class, 'store']);
        Route::get('ticketings', [CustomerTicketingController::class, 'index']);
        Route::get('ticketings/{ticketing}', [CustomerTicketingController::class, 'show']);
        Route::get('bantuan', [BantuanController::class, 'index']);
        Route::get('bantuan/{bantuan}', [BantuanController::class, 'show']);
    });
});