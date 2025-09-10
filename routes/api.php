<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;


Route::middleware(['web', 'userAPIdetails'])->group(function () {
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::post('user_tasks', [TaskController::class, 'user_tasks']);
    Route::get('user_tasks_list', [TaskController::class, 'index']);
});
