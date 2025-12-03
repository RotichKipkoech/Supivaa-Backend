<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\PageController as WebPageController;
use App\Http\Controllers\Web\SectionController as WebSectionController;
use App\Http\Controllers\Web\MediaController as WebMediaController;
use App\Http\Controllers\Web\SettingController as WebSettingController;

Route::get('/', function () {
    return view('welcome');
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
    
    // Media Management
    Route::resource('media', WebMediaController::class);
    Route::post('media/upload', [WebMediaController::class, 'upload'])->name('media.upload');
    
    // Settings Management
    Route::get('settings', [WebSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [WebSettingController::class, 'update'])->name('settings.update');
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
