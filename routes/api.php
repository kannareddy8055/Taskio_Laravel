<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;             
use App\Http\Controllers\ProjectsController;     
use App\Http\Controllers\TasksController;  

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::apiResource('project', ProjectsController::class);
Route::apiResource('task', TasksController::class);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/task', [TaskController::class, 'store']);
    Route::get('/task/{id}', [TaskController::class, 'show']);
});
