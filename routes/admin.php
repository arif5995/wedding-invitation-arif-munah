<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\WeddingController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\LoveStoryController;
use App\Http\Controllers\Admin\WeddingGiftController;
use App\Http\Controllers\Admin\WishController as AdminWishController;
use Illuminate\Support\Facades\Route;

// Admin Login
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Protected Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Weddings
    Route::resource('weddings', WeddingController::class)->except(['show']);

    // Events
    Route::prefix('weddings/{wedding}')->name('weddings.')->group(function () {
        Route::resource('events', EventController::class)->except(['show']);
    });

    // Galleries
    Route::prefix('weddings/{wedding}')->name('weddings.')->group(function () {
        Route::resource('galleries', GalleryController::class)->except(['show']);
    });

    // Love Stories
    Route::prefix('weddings/{wedding}')->name('weddings.')->group(function () {
        Route::resource('stories', LoveStoryController::class)->except(['show']);
    });

    // Wedding Gifts
    Route::prefix('weddings/{wedding}')->name('weddings.')->group(function () {
        Route::resource('gifts', WeddingGiftController::class)->except(['show']);
    });

    // Wishes
    Route::resource('wishes', AdminWishController::class)->only(['index', 'destroy']);
});