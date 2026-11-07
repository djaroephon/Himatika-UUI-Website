<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MeetingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ==================================================
// HALAMAN AWAL (PUBLIC / SEBELUM LOGIN)
// ==================================================
// Pertama kali buka domain '/', nampilin halaman Welcome 3D/Cyber
// Ubah nama rutenya jadi 'landing'
Route::get('/', [LandingPageController::class, 'index'])->name('landing');

// ==================================================
// HALAMAN UTAMA & DASHBOARD (SESUDAH LOGIN)
// ==================================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Halaman Dashboard Utama
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

});

// ==================================================
// FITUR MAHASISWA
// ==================================================
Route::middleware(['auth', 'verified'])->group(function () {

    // Community Feed
    Route::get('/feed', [PostController::class, 'index'])->name('feed.index');
    Route::post('/feed', [PostController::class, 'store'])->name('feed.store');
    Route::post('/feed/{post}/like', [PostController::class, 'toggleLike'])->name('feed.like');
    Route::post('/feed/{post}/comment', [PostController::class, 'storeComment'])->name('feed.comment');
    Route::delete('/feed/{post}', [PostController::class, 'destroy'])->name('feed.destroy');

    // Informasi Rapat
    Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index');
    Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store');

});

// ==================================================
// ADMIN / PENGURUS
// ==================================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('news', NewsController::class);
        Route::resource('events', EventController::class);
        Route::resource('galleries', GalleryController::class);

    });

// ==================================================
// MIDDLEWARE PROFILE BREEZE
// ==================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==================================================
// AUTHENTICATION
// ==================================================
require __DIR__.'/auth.php';