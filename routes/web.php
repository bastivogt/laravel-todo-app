<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;

// Route::get('/', function () {
//     return view('welcome');
// });



Route::get('/', function () {
    return redirect()->route('todos.index');
});

Route::view('/offline', 'offline')->name('offline');

Route::middleware('guest')->group(function() {
    Route::get('auth/login', [AuthController::class, 'showLoginForm'])->name('auth.show.login.form');
    Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('auth/register', [AuthController::class, 'showRegisterForm'])->name('auth.show.register.form');
    Route::post('auth/register', [AuthController::class, 'register'])->name('auth.register');
});

Route::middleware('auth')->group(function() {
    // Route::get('/', function () {
    //     return view('todo.index');
    // });

    Route::resource('todos', TodoController::class)
        ->except(['show']);
    Route::post('todos/{todo}/toggle-done', [TodoController::class, 'toggleDone'])->name('todos.toggle.done');
    
    Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('auth/edit-profile', [AuthController::class, 'editProfile'])->name('auth.edit.profile');
    Route::put('auth/update-profile', [AuthController::class, 'updateProfile'])->name('auth.update.profile');
    Route::get('auth/edit-password', [AuthController::class, 'editPassword'])->name('auth.edit.password');
    Route::put('auth/update-password', [AuthController::class, 'updatePassword'])->name('auth.update.password');
});


