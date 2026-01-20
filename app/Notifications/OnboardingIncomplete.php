<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class OnboardingIncomplete extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['database']; // remove broadcast for now unless configured
    }

    public function toDatabase($notifiable)
    {
        return [
            'key' => 'onboarding_incomplete',
            'type' => 'onboarding_incomplete',
            'title' => 'Complete your onboarding',
            'message' => 'Please finish your onboarding steps.',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'type' => 'onboarding_incomplete',
            'title' => 'Complete your onboarding',
            'message' => 'Please finish your onboarding steps.',
        ]);
    }
}
