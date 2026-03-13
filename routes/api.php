<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/products', [\App\Http\Controllers\ProductController::class, 'apiIndex']);

use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\PromoCodeController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    // Route::get('/user', [AuthController::class, 'user']); // Duplicate removed

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::post('/check-account', [TransactionController::class, 'checkAccount']);

    // Promo Codes
    Route::get('/promo-codes', [PromoCodeController::class, 'index']); // Admin
    Route::post('/promo-codes', [PromoCodeController::class, 'store']); // Admin
    Route::put('/promo-codes/{id}', [PromoCodeController::class, 'update']); // Admin
    Route::delete('/promo-codes/{id}', [PromoCodeController::class, 'destroy']); // Admin
    Route::post('/promo-codes/validate', [PromoCodeController::class, 'validateCode']); // User
});
