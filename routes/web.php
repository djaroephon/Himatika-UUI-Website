
<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MeetingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ==================================================
// HALAMAN AWAL
// ==================================================

Route::get('/', function () {
    return redirect()->route('login');
})->name('landing');

// Landing page lama tetap tersedia jika diperlukan
Route::get('/home', [LandingPageController::class, 'index'])
    ->name('home');

// ==================================================
// DASHBOARD
// ==================================================

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ==================================================
// FITUR MAHASISWA
// ==================================================

Route::middleware('auth')->group(function () {

    // Community Feed
    Route::get('/feed', [PostController::class, 'index'])
        ->name('feed.index');

    Route::post('/feed', [PostController::class, 'store'])
        ->name('feed.store');

    Route::post('/feed/{post}/like', [PostController::class, 'toggleLike'])
        ->name('feed.like');

    Route::post('/feed/{post}/comment', [PostController::class, 'storeComment'])
        ->name('feed.comment');

    Route::delete('/feed/{post}', [PostController::class, 'destroy'])
        ->name('feed.destroy');

    // Informasi Rapat
    Route::get('/meetings', [MeetingController::class, 'index'])
        ->name('meetings.index');

    Route::post('/meetings', [MeetingController::class, 'store'])
        ->name('meetings.store');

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
// AUTHENTICATION
// ==================================================

require __DIR__.'/auth.php';
