<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/auth')->group(function () {
    Route::middleware(['auth:sanctum', 'verified'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('email/verification/resend', [AuthController::class, 'resendVerificationEmail'])->withoutMiddleware(['verified']);
    });

    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::get('email/verify/{id}/{hash}', [AuthController::class, 'verify'])->name('verification.verify')->middleware(['signed', 'throttle:6,1']);
});
