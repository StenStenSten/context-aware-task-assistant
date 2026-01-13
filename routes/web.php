<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CalendarController;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\EnsureOnboardingNotCompleted;
use App\Http\Controllers\ShoppingListController;

// Public welcome page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

// Dashboard (protected)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Tasks and habits (protected)
Route::resource('tasks', TaskController::class)->middleware('auth');
Route::resource('habits', HabitController::class)->middleware('auth');

// Onboarding routes (protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.start');

    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');
});

// Account routes
Route::middleware('auth')->group(function () {
    Route::get('/account', [App\Http\Controllers\AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [App\Http\Controllers\AccountController::class, 'update'])->name('account.update');
});

// Chat feature (protected)
Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
});

// Calendar feature (protected)
Route::middleware('auth')->group(function () {
    Route::get('/calendar', [App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');
});


// Google OAuth routes
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);


// Fetch unread notifications (protected)
Route::get('/notifications/unread', function () {
    return auth()->user()->unreadNotifications()->latest()->get();
})->middleware('auth');

// Onboarding middleware 
Route::middleware(['auth'])->group(function () {

    Route::get('/onboarding', [OnboardingController::class, 'index'])
        ->middleware(EnsureOnboardingNotCompleted::class)
        ->name('onboarding.start');

    Route::post('/onboarding', [OnboardingController::class, 'store'])
        ->middleware(EnsureOnboardingNotCompleted::class)
        ->name('onboarding.store');

});

// Shopping list routes
Route::middleware('auth')->group(function () {
    Route::get('/shopping-list', [ShoppingListController::class, 'index'])
        ->name('shopping.index');

    Route::post('/shopping-list', [ShoppingListController::class, 'store'])
        ->name('shopping.store');

    Route::patch('/shopping-list/{item}/toggle', [ShoppingListController::class, 'togglePurchased'])
        ->name('shopping.toggle');

    Route::delete('/shopping-list/{item}', [ShoppingListController::class, 'destroy'])
        ->name('shopping.destroy');
});
