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

        // Prevent duplicate unread notifications
        $alreadyNotified = $user->notifications()
            ->where('type', OnboardingIncomplete::class)
            ->whereNull('read_at')
            ->exists();

        if (!$alreadyNotified) {
            $user->notify(new OnboardingIncomplete());
        }

        // Debug log
        \Log::info('Login listener fired', ['user_id' => $user->id]);
    }
}
