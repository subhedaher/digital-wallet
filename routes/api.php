<?php

use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/wallet')->middleware(['auth:sanctum', 'verified', 'active.wallet'])->group(function () {
    Route::post('deposit', [WalletController::class, 'deposit']);
    Route::post('withdrawal', [WalletController::class, 'withdrawal']);
    Route::post('transfer', [WalletController::class, 'transfer']);
    Route::get('transactions', [WalletController::class, 'transactions']);
});
