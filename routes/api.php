<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CalendarApiController;
use App\Http\Controllers\Api\ChatApiController;
use App\Http\Controllers\Api\DashboardApiController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\GroupTaskApiController;
use App\Http\Controllers\Api\HabitApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\ShoppingItemApiController;
use App\Http\Controllers\Api\TaskApiController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login/google', [AuthController::class, 'googleLogin']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/account', [AuthController::class, 'account']);
        Route::put('/account', [AuthController::class, 'updateAccount']);

        Route::get('/dashboard', DashboardApiController::class);

        Route::apiResource('tasks', TaskApiController::class);
        Route::post('habits/{habit}/complete', [HabitApiController::class, 'complete']);
        Route::apiResource('habits', HabitApiController::class);

        Route::get('/groups', [GroupController::class, 'index']);
        Route::post('/groups', [GroupController::class, 'store']);
        Route::get('/groups/{group}/tasks', [GroupTaskApiController::class, 'index']);
        Route::post('/groups/{group}/tasks', [GroupTaskApiController::class, 'store']);
        Route::get('/groups/{group}', [GroupController::class, 'show']);

        Route::get('/shopping-items', [ShoppingItemApiController::class, 'index']);
        Route::post('/shopping-items', [ShoppingItemApiController::class, 'store']);
        Route::patch('/shopping-items/{shopping_item}', [ShoppingItemApiController::class, 'update']);
        Route::delete('/shopping-items/{shopping_item}', [ShoppingItemApiController::class, 'destroy']);
        Route::patch('/shopping-items/{shopping_item}/toggle', [ShoppingItemApiController::class, 'toggle']);

        Route::get('/calendar/events', [CalendarApiController::class, 'events']);

        Route::get('/chat/messages', [ChatApiController::class, 'index']);
        Route::post('/chat/messages', [ChatApiController::class, 'store']);

        Route::get('/notifications', [NotificationApiController::class, 'index']);
        Route::get('/notifications/unread-count', [NotificationApiController::class, 'unreadCount']);
        Route::post('/notifications/{notification}/read', [NotificationApiController::class, 'markRead']);
    });
});
