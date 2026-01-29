<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskApiController;
use App\Http\Controllers\Api\HabitApiController;
use App\Http\Controllers\Api\GroupController;

// Public API auth
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Protected API (SPA / React)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('tasks', TaskApiController::class);
    Route::apiResource('habits', HabitApiController::class);

    Route::get('/account', [AuthController::class, 'account']);
    Route::put('/account', [AuthController::class, 'updateAccount']);

});

// Test
Route::get('/test', fn() => ['message' => 'API routes loaded']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/groups', [GroupController::class, 'index']);
    Route::post('/groups', [GroupController::class, 'store']);
    Route::get('/groups/{group}', [GroupController::class, 'show']);
});

Route::post('/login/google', [AuthController::class, 'googleLogin']);
