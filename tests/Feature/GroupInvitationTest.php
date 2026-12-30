<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\GroupInvitation;
use App\Models\User;
use App\Notifications\GroupInvitationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class GroupInvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_manage_group_routes(): void
    {
        $owner = User::factory()->create();
        $group = $this->makeGroup($owner);

        $this->post('/groups/'.$group->id.'/invite', ['email' => 'a@example.com'])->assertRedirect('/login');
        $this->post('/groups/'.$group->id.'/leave')->assertRedirect('/login');
        $this->delete('/groups/'.$group->id)->assertRedirect('/login');
        $this->get('/group-invitations/accept/sometoken')->assertRedirect('/login');
    }

    public function test_non_owner_cannot_invite_members(): void
    {
        Notification::fake();

        $owner = User::factory()->create();
        $member = User::factory()->create();
        $group = $this->makeGroup($owner);
        $group->users()->attach($member->id, ['role' => 'member']);

        $this->actingAs($member)
            ->post('/groups/'.$group->id.'/invite', ['email' => 'new@example.com'])
            ->assertForbidden();

        Notification::assertNothingSent();
    }

    public function test_owner_can_invite_existing_user(): void
    {
        Notification::fake();

        $owner = User::factory()->create();
        $invitee = User::factory()->create(['email' => 'invitee@example.com']);
        $group = $this->makeGroup($owner);

        $this->actingAs($owner)
            ->post('/groups/'.$group->id.'/invite', ['email' => 'Invitee@Example.com'])
            ->assertRedirect();

        Notification::assertSentTo($invitee, GroupInvitationNotification::class, function (GroupInvitationNotification $notification) {
            $payload = $notification->toDatabase(null);

            return ! array_key_exists('token', $payload)
                && isset($payload['invitation_id']);
        });
        $this->assertDatabaseHas('group_invitations', [
            'group_id' => $group->id,
            'email' => 'invitee@example.com',
        ]);
    }

    public function test_existing_user_database_notification_does_not_store_plaintext_token(): void
    {
        $owner = User::factory()->create();
        $invitee = User::factory()->create(['email' => 'invitee@example.com']);
        $group = $this->makeGroup($owner);

        $this->actingAs($owner)
            ->post('/groups/'.$group->id.'/invite', ['email' => 'invitee@example.com'])
            ->assertRedirect();

        $notification = $invitee->fresh()->notifications()->first();

        $this->assertNotNull($notification);
        $this->assertArrayNotHasKey('token', $notification->data);
        $this->assertSame($group->id, $notification->data['group_id']);
        $this->assertNotEmpty($notification->data['invitation_id']);
    }

    public function test_unknown_email_invitation_is_sent_by_mail_with_token_link(): void
    {
        Notification::fake();

        $owner = User::factory()->create();
        $group = $this->makeGroup($owner);

        $this->actingAs($owner)
            ->post('/groups/'.$group->id.'/invite', ['email' => 'newperson@example.com'])
            ->assertRedirect();

        Notification::assertSentOnDemand(GroupInvitationNotification::class, function (GroupInvitationNotification $notification) {
            $mail = $notification->toMail(null);

            return is_string($notification->plainToken)
                && str_contains($mail->actionUrl, '/group-invitations/accept/'.$notification->plainToken);
        });
    }

    public function test_invitee_can_accept_from_in_app_notification_without_stored_token(): void
    {
        [$invitation] = $this->makeInvitation();
        $invitee = User::where('email', $invitation->email)->first();

        $this->actingAs($invitee)
            ->get('/group-invitations/'.$invitation->id.'/accept')
            ->assertRedirect('/groups/'.$invitation->group_id);

        $this->assertTrue($invitation->group->users()->where('users.id', $invitee->id)->exists());
        $this->assertNotNull($invitation->fresh()->accepted_at);
    }

    public function test_user_cannot_accept_another_users_invitation_by_id(): void
    {
        [$invitation] = $this->makeInvitation();
        $other = User::factory()->create(['email' => 'other@example.com']);

        $this->actingAs($other)
            ->get('/group-invitations/'.$invitation->id.'/accept')
            ->assertForbidden();

        $this->assertFalse($invitation->group->users()->where('users.id', $other->id)->exists());
    }

    public function test_invitee_can_accept_matching_invitation(): void
    {
        [$invitation, $token] = $this->makeInvitation();

        $invitee = User::where('email', $invitation->email)->first();

        $this->actingAs($invitee)
            ->get('/group-invitations/accept/'.$token)
            ->assertRedirect('/groups/'.$invitation->group_id);

        $this->assertTrue($invitation->group->users()->where('users.id', $invitee->id)->exists());
        $this->assertNotNull($invitation->fresh()->accepted_at);
    }

    public function test_user_cannot_accept_invitation_for_another_email(): void
    {
        [$invitation, $token] = $this->makeInvitation();
        $other = User::factory()->create(['email' => 'other@example.com']);

        $this->actingAs($other)
            ->get('/group-invitations/accept/'.$token)
            ->assertForbidden();

        $this->assertFalse($invitation->group->users()->where('users.id', $other->id)->exists());
        $this->assertNull($invitation->fresh()->accepted_at);
    }

    public function test_expired_invitation_cannot_be_accepted(): void
    {
        [$invitation, $token] = $this->makeInvitation();
        $invitation->update(['expires_at' => now()->subMinute()]);
        $invitee = User::where('email', $invitation->email)->first();

        $this->actingAs($invitee)
            ->get('/group-invitations/accept/'.$token)
            ->assertRedirect('/groups');

        $this->assertFalse($invitation->group->users()->where('users.id', $invitee->id)->exists());
    }

    public function test_invitation_token_cannot_be_reused(): void
    {
        [$invitation, $token] = $this->makeInvitation();
        $invitee = User::where('email', $invitation->email)->first();

        $this->actingAs($invitee)->get('/group-invitations/accept/'.$token)->assertRedirect();

        $this->actingAs($invitee)
            ->get('/group-invitations/accept/'.$token)
            ->assertNotFound();
    }

    public function test_non_member_cannot_view_group(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $group = $this->makeGroup($owner);

        $this->actingAs($stranger)->get('/groups/'.$group->id)->assertForbidden();
    }

    private function makeGroup(User $owner): Group
    {
        $group = Group::create([
            'name' => 'Thesis Team',
            'owner_id' => $owner->id,
        ]);
        $group->users()->attach($owner->id, ['role' => 'owner']);

        return $group;
    }

    /**
     * @return array{0: GroupInvitation, 1: string}
     */
    private function makeInvitation(): array
    {
        $owner = User::factory()->create();
        $invitee = User::factory()->create(['email' => 'invitee@example.com']);
        $group = $this->makeGroup($owner);
        $token = 'plain-invitation-token-value-1234567890';

        $invitation = GroupInvitation::create([
            'group_id' => $group->id,
            'email' => $invitee->email,
            'token' => GroupInvitation::hashToken($token),
            'expires_at' => now()->addDay(),
        ]);

        return [$invitation, $token];
    }
}
