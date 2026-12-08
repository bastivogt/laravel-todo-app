<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('todo.index');
});

Route::middleware('guest')->group(function() {
    Route::get('auth/login', [AuthController::class, 'showLoginForm'])->name('auth.show.login.form');
    Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
});

Route::middleware('auth')->group(function() {
    Route::get('/', function () {
        return view('todo.index');
    });
    Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

});
