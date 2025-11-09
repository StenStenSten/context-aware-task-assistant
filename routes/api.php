<?php


use App\Http\Controllers\OnboardingController;



Route::middleware('auth:sanctum')->post('/onboarding', [OnboardingController::class, 'store']);
