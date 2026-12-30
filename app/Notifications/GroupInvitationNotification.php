<?php

namespace App\Notifications;

use App\Models\GroupInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GroupInvitationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public GroupInvitation $invitation,
        public ?string $plainToken = null
    ) {}

    public function via($notifiable)
    {
        if ($notifiable instanceof \App\Models\User) {
            return ['database'];
        }

        return ['mail'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'group_invitation',
            'title' => 'Group invitation',
            'message' => 'You have been invited to join the group: '.$this->invitation->group->name,
            'group_id' => $this->invitation->group->id,
            'group_name' => $this->invitation->group->name,
            'invitation_id' => $this->invitation->id,
        ];
    }

    public function toMail($notifiable)
    {
        if (! is_string($this->plainToken) || $this->plainToken === '') {
            throw new \InvalidArgumentException('Invitation mail requires a plaintext token.');
        }

        return (new MailMessage)
            ->subject('You were invited to a group')
            ->line('You have been invited to join the group:')
            ->line($this->invitation->group->name)
            ->action(
                'Accept Invitation',
                url('/group-invitations/accept/'.$this->plainToken)
            );
    }
}
