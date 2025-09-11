<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Admin\FooterSettingController;

// Add a middleware('admin') as appropriate for your setup!
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'admin'], function() {
    Route::get('/footer-settings', [FooterSettingController::class, 'edit'])->name('footer_settings.edit');
    Route::post('/footer-settings', [FooterSettingController::class, 'update'])->name('footer_settings.update');
});
// Frontend Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::resource('footer-settings', Admin\FooterSettingController::class)->only(['edit','update']);

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest admin routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });
    
    // Protected admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::resource('pages', AdminPageController::class);
    });
});

// Frontend dynamic pages (keep this last to avoid conflicts)
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
