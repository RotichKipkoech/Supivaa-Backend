<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PageController as WebPageController;
use App\Http\Controllers\Web\SectionController as WebSectionController;
use App\Http\Controllers\Web\MediaController as WebMediaController;
use App\Http\Controllers\Web\SettingController as WebSettingController;

// Redirect root to login or admin
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

Auth::routes();

// Admin Panel Routes (Protected by auth middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Pages Management
    Route::resource('pages', WebPageController::class);
    
    // Sections Management
    Route::get('pages/{page}/sections', [WebSectionController::class, 'index'])->name('pages.sections.index');
    Route::get('pages/{page}/sections/create', [WebSectionController::class, 'create'])->name('pages.sections.create');
    Route::post('pages/{page}/sections', [WebSectionController::class, 'store'])->name('pages.sections.store');
    Route::get('sections/{section}/edit', [WebSectionController::class, 'edit'])->name('sections.edit');
    Route::put('sections/{section}', [WebSectionController::class, 'update'])->name('sections.update');
    Route::delete('sections/{section}', [WebSectionController::class, 'destroy'])->name('sections.destroy');
    
    // Media Management - FIX: Specify parameter name
    Route::resource('media', WebMediaController::class)->parameters([
        'media' => 'media'
    ]);
    
    // Settings Management
    Route::get('settings', [WebSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [WebSettingController::class, 'update'])->name('settings.update');
});