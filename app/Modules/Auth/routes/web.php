<?php

use App\Modules\Auth\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('auth/login', [AuthController::class, 'showLoginForm'])->name('auth.show.login.form');
    Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('auth/register', [AuthController::class, 'showRegisterForm'])->name('auth.show.register.form');
    Route::post('auth/register', [AuthController::class, 'register'])->name('auth.register');
});

Route::middleware('auth')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('auth/edit-profile', [AuthController::class, 'editProfile'])->name('auth.edit.profile');
    Route::put('auth/update-profile', [AuthController::class, 'updateProfile'])->name('auth.update.profile');
    Route::get('auth/edit-password', [AuthController::class, 'editPassword'])->name('auth.edit.password');
    Route::put('auth/update-password', [AuthController::class, 'updatePassword'])->name('auth.update.password');
});
