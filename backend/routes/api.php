<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/tasks',
        [TaskController::class,'index']);

    Route::post('/tasks',
        [TaskController::class,'store']);

    Route::delete('/tasks/{id}',
        [TaskController::class,'destroy']);

    Route::put('/tasks/{id}/toggle',
        [TaskController::class,'toggle']);

    Route::put('/tasks/{id}',
        [TaskController::class,'update']);

    Route::post('/logout',
        [AuthController::class,'logout']);

});
Route::post('/register',
    [AuthController::class,'register']);

Route::post('/login',
    [AuthController::class,'login']);
