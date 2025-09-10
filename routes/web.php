<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);


Route::middleware(['web', 'userdetails'])->group(function () {
    Route::get('/project', function () {
        return view('project');
    });

    Route::get('/task', function () {
        return view('task');
    });
    Route::get('/user-task', function () {
        return view('user_task');
    });
});
