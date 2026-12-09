<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\Admin\ModerationController;
use App\Http\Controllers\FavoriteController;


Route::get('/', [AdController::class, 'index'])->name('ads.index');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    
    Route::get('/ads/create', [AdController::class, 'create'])->name('ads.create');
    Route::post('/ads', [AdController::class, 'store'])->name('ads.store');

    Route::get('/my-ads', [AdController::class, 'myAds'])->name('my-ads.index');

    Route::get('/ads/{id}/edit', [AdController::class, 'edit'])->name('ads.edit');
    Route::put('/ads/{id}', [AdController::class, 'update'])->name('ads.update');
    Route::delete('/ads/{id}', [AdController::class, 'destroy'])->name('ads.destroy');
    
    Route::delete('/images/{id}', [AdController::class, 'deleteImage'])->name('ads.images.destroy');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{adId}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});

Route::get('/ads/{id}', [AdController::class, 'show'])->name('ads.show');


Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/moderation', [ModerationController::class, 'index'])->name('moderation.index');
    Route::patch('/moderation/{id}/approve', [ModerationController::class, 'approve'])->name('moderation.approve');
    Route::patch('/moderation/{id}/reject', [ModerationController::class, 'reject'])->name('moderation.reject');
});