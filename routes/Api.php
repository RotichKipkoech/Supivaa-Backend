<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\SectionItemController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;

// Public API Routes
Route::prefix('v1')->group(function () {
    Route::get('pages', [PageController::class, 'index']);
    Route::get('pages/{slug}', [PageController::class, 'show']);
    Route::get('settings', [SettingsController::class, 'index']);
    Route::get('settings/analytics', [SettingsController::class, 'analytics']);
});

// Admin Authentication Routes
Route::prefix('admin')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    
    // Protected Admin Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        
        // Pages Management
        Route::apiResource('pages', AdminPageController::class);
        
        // Sections Management
        Route::apiResource('sections', SectionController::class)->except(['index', 'show']);
        Route::post('sections/reorder', [SectionController::class, 'reorder']);
        
        // Section Items Management
        Route::apiResource('section-items', SectionItemController::class)->except(['index', 'show']);
        
        // Media Management
        Route::apiResource('media', MediaController::class);
        
        // Settings Management
        Route::get('settings', [AdminSettingsController::class, 'index']);
        Route::put('settings', [AdminSettingsController::class, 'update']);
    });
});