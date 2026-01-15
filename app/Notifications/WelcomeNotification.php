<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class WelcomeNotification extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['database']; // remove broadcast for now unless configured
    }

    public function toDatabase($notifiable)
    {
        return [
            'key' => 'welcome',
            'title' => 'Welcome to the app',
            'message' => 'Welcome to using CATA!',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'type' => 'welcome',
            'title' => 'Welcome to the app',
            'message' => 'Welcome to using CATA!',
        ]);
    }
}
