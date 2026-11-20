<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ForcePasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('force-change-password', [ForcePasswordController::class, 'edit'])->name('password.force.edit');
    Route::put('force-change-password', [ForcePasswordController::class, 'update'])->name('password.force.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});