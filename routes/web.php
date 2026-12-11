<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TodoController;

// Route::get('/', function () {
//     return view('welcome');
// });



Route::get('/', function () {
    return redirect()->route('todos.index');
});

Route::view('/offline', 'offline')->name('offline');

Route::middleware('auth')->group(function() {
    // Route::get('/', function () {
    //     return view('todo.index');
    // });

    Route::resource('todos', TodoController::class)
        ->except(['show']);
    Route::post('todos/{todo}/toggle-done', [TodoController::class, 'toggleDone'])->name('todos.toggle.done');
});


