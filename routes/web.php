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
use App\Http\Middleware\EnsureOnboardingNotCompleted;
use App\Http\Controllers\ShoppingListController;
use App\Http\Controllers\GroupTaskController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\GroupInvitationController;
use Illuminate\Notifications\DatabaseNotification;
use App\Http\Controllers\HelpCenterController;
use Cloudstudio\Ollama\Facades\Ollama;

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

// Google OAuth routes
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Password reset
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');

// Dashboard
Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Tasks & habits
Route::middleware('auth')->resource('tasks', TaskController::class);
Route::middleware('auth')->post('habits/{habit}/complete', [HabitController::class, 'complete'])
    ->name('habits.complete');
Route::middleware('auth')->resource('habits', HabitController::class);

// Onboarding
Route::middleware(['auth', EnsureOnboardingNotCompleted::class])->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.start');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');
});

// Account
Route::middleware('auth')->group(function () {
    Route::get('/account', [App\Http\Controllers\AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [App\Http\Controllers\AccountController::class, 'update'])->name('account.update');
});

// Chat
Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
});

// Calendar
Route::middleware('auth')->group(function () {
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');
});

// Shopping page
Route::middleware('auth')->get('/shopping', [ShoppingListController::class, 'showPage'])->name('shopping.index');

// Shopping list actions
Route::middleware('auth')->prefix('shopping-list')->group(function () {
    Route::post('/', [ShoppingListController::class, 'store'])->name('shopping.store');
    Route::patch('{item}/toggle', [ShoppingListController::class, 'togglePurchased'])->name('shopping.toggle');
    Route::delete('{item}', [ShoppingListController::class, 'destroy'])->name('shopping.destroy');
});

// Group routes
Route::middleware('auth')->group(function () {

    Route::resource('groups', GroupController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::post('/groups/{group}/tasks', [GroupTaskController::class, 'store'])
        ->name('groups.tasks.store');
});

Route::middleware('auth')->post(
    '/groups/{group}/invite',
    [GroupInvitationController::class, 'store']
)->name('groups.invite.store');

Route::get(
    '/group-invitations/accept/{token}',
    [GroupInvitationController::class, 'accept']
)->name('group-invitations.accept');

Route::post('/groups/{group}/users/{user}/make-admin', [GroupController::class, 'makeAdmin'])->name('groups.users.make-admin');
Route::post('/groups/{group}/users/{user}/transfer-ownership', [GroupController::class, 'transferOwnership'])->name('groups.users.transfer-ownership');

// Delete the group 
Route::delete('/groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');

// Leave the group 
Route::post('/groups/{group}/leave', [GroupController::class, 'leave'])->name('groups.leave');

// Mark a notification as read (used by navbar dropdown JS)
Route::middleware('auth')->post('/notifications/{notification}/read', function (DatabaseNotification $notification) {
    if (
        $notification->notifiable_id !== auth()->id() ||
        $notification->notifiable_type !== get_class(auth()->user())
    ) {
        abort(403);
    }

    $notification->markAsRead();

    return response()->json(['status' => 'ok']);
})->name('notifications.read');

// Helpcenter route
Route::get('/help-center', [HelpCenterController::class, 'index'])
    ->name('helpcenter.index');

Route::get('/test-ai', function () {
    $response = Ollama::model('llama3.1')
        ->prompt('Hello! Are you running on the GPU?')
        ->ask();

    return $response['response'];
});