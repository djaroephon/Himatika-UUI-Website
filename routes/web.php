<?php

use App\Http\Controllers\CMS\EventController;
use App\Http\Controllers\CMS\GalleryController;
use App\Http\Controllers\CMS\NewsController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ==================================================
// 1. HALAMAN UTAMA / WELCOME PAGE (PUBLIK)
// ==================================================
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin'    => Route::has('login'),
        'canRegister' => false,
    ]);
})->name('home');

// ==================================================
// 2. DASHBOARD UTAMA
// ==================================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // Penjaga rute sementara biar Ziggy tak error saat Haykal merombak Dashboard.vue
    Route::redirect('/feed', '/dashboard')->name('feed.index');
    Route::redirect('/meetings', '/dashboard')->name('meetings.index');
});

// ==================================================
// 3. FITUR SUPER ADMIN (KELOLA AKUN & PENGURUS)
// ==================================================
Route::middleware(['auth', 'verified', 'role:super_admin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [SuperAdminController::class, 'users'])->name('users.index');
        Route::post('/users', [SuperAdminController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [SuperAdminController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [SuperAdminController::class, 'destroy'])->name('users.destroy');
    });

// ==================================================
// 4. FITUR MODUL CMS (BERITA, GALERI, EVENT)
// ==================================================
Route::middleware(['auth', 'verified', 'role:admin_cms,super_admin'])
    ->prefix('cms') // <-- Ubah dari 'admin' ke 'cms' biar URL browser jadi /cms/news
    ->name('admin.') // Nama rute tetep 'admin.' biar kodingan Vue Haykal gak error
    ->group(function () {
        // Berita (News)
        Route::get('/news', [NewsController::class, 'index'])->name('news.index');
        Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
        Route::post('/news', [NewsController::class, 'store'])->name('news.store');
        Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{news}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');

        // Galeri (Galleries)
        Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.index');
        Route::get('/galleries/create', [GalleryController::class, 'create'])->name('galleries.create');
        Route::post('/galleries', [GalleryController::class, 'store'])->name('galleries.store');
        Route::get('/galleries/{gallery}/edit', [GalleryController::class, 'edit'])->name('galleries.edit');
        Route::put('/galleries/{gallery}', [GalleryController::class, 'update'])->name('galleries.update');
        Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');

        // Event
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    });
// ==================================================
// 5. FITUR PROGRAM KERJA (PROKER) MULTI-ROLE
// ==================================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/{program}/download', [ProgramController::class, 'downloadProposal'])->name('programs.download');

    // Khusus Kadiv (Buat & Ajukan Proker)
    Route::middleware(['role:kadiv,super_admin'])->group(function () {
        Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
        Route::post('/programs/{program}/submit', [ProgramController::class, 'submit'])->name('programs.submit');
    });

    // Khusus Sekretaris (Review Kelengkapan Dokumen)
    Route::middleware(['role:sekretaris,super_admin'])->group(function () {
        Route::post('/programs/{program}/review-sekretaris', [ProgramController::class, 'reviewSekretaris'])->name('programs.review.sekretaris');
    });

    // Khusus Kahim (Approval Akhir & Publikasi)
    Route::middleware(['role:kahim,super_admin'])->group(function () {
        Route::post('/programs/{program}/review-kahim', [ProgramController::class, 'reviewKahim'])->name('programs.review.kahim');
    });
});

require __DIR__.'/auth.php';