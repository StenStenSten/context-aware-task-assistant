<?php

namespace App\Notifications;

use App\Models\GroupInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class GroupInvitationNotification extends Notification
{
    use Queueable;

    public function __construct(public GroupInvitation $invitation)
    {
    }

    public function via($notifiable)
    {
        // If notifiable is a User → database notification
        if ($notifiable instanceof \App\Models\User) {
            return ['database'];
        }

        // Otherwise → email
        return ['mail'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'group_invitation',
            'title' => 'Group invitation',
            'message' => 'You have been invited to join the group: ' . $this->invitation->group->name,
            'group_id' => $this->invitation->group->id,
            'group_name' => $this->invitation->group->name,
            'token' => $this->invitation->token,
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('You were invited to a group')
            ->line('You have been invited to join the group:')
            ->line($this->invitation->group->name)
            ->action(
                'Accept Invitation',
                url('/group-invitations/accept/' . $this->invitation->token)
            );
    }
}
