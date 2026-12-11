<?php

use App\Http\Controllers\AdminSessionController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/admin')->group(function () {
    Route::get('session', [AdminSessionController::class, 'show']);
    Route::post('login', [AdminSessionController::class, 'store'])->middleware('throttle:20,1');
    Route::post('logout', [AdminSessionController::class, 'destroy']);
});
