<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use App\Notifications\OnboardingIncomplete;

class SendOnboardingNotification
{
    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;

        // Do nothing if onboarding is already completed
        if ($user->onboarding_completed) {
            return;
        }

        // Check if there's already an unread notification
        $hasUnreadNotification = $user->notifications()
            ->where('type', OnboardingIncomplete::class)
            ->whereNull('read_at')
            ->exists();

        // If no unread notification exists, send a new one
        // This ensures users are always reminded if they dismiss/read the notification
        if (!$hasUnreadNotification) {
            $user->notify(new OnboardingIncomplete());
        }
    }
}
