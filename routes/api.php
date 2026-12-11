<?php

use App\Http\Controllers\Api\ClickController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\SiteController;
use Illuminate\Support\Facades\Route;

// Public website API (served under /api). The React site reads these; see src/api.js there.
Route::get('settings', [SiteController::class, 'settings']);
Route::get('testimonials', [SiteController::class, 'testimonials']);
Route::get('posts', [SiteController::class, 'posts']);
Route::post('lead', [LeadController::class, 'store'])->middleware('throttle:30,1');
Route::post('click', [ClickController::class, 'store'])->middleware('throttle:120,1');
