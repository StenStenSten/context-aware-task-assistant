<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskApiController;
use App\Http\Controllers\Api\HabitApiController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected routes (require token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Tasks API
    Route::apiResource('tasks', TaskApiController::class);

    // Habits API
    Route::apiResource('habits', HabitApiController::class);

    // Account info
    Route::get('/account', [AuthController::class, 'account']);
    Route::put('/account', [AuthController::class, 'updateAccount']);
});


// Api test route
Route::get('/test', function () {
    return ['message' => 'API routes loaded!'];
});