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

Route::middleware('guest')->group(function() {
    Route::get('auth/login', [AuthController::class, 'showLoginForm'])->name('auth.show.login.form');
    Route::post('auth/login', [AuthController::class, 'login'])->name('auth.login');
});

Route::middleware('auth')->group(function() {
    // Route::get('/', function () {
    //     return view('todo.index');
    // });

    Route::resource('todos', TodoController::class)
        ->except(['show']);
    Route::post('todos/{todo}/toggle-done', [TodoController::class, 'toggleDone'])->name('todos.toggle.done');
    
    Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

});


