<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupInvitation;
use App\Models\User;
use App\Notifications\GroupInvitationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class GroupInvitationController extends Controller
{
    public function store(Request $request, Group $group)
    {
        $this->authorize('ownerOnly', $group);

        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $email = Str::lower($validated['email']);

        if ($group->users()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return back()->withErrors('User already in group.');
        }

        $pending = GroupInvitation::where('group_id', $group->id)
            ->whereRaw('LOWER(email) = ?', [$email])
            ->whereNull('accepted_at')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->exists();

        if ($pending) {
            return back()->withErrors('Invitation already sent.');
        }

        $plainToken = Str::random(64);

        $invitation = GroupInvitation::create([
            'group_id' => $group->id,
            'email' => $email,
            'token' => GroupInvitation::hashToken($plainToken),
            'expires_at' => now()->addDays(7),
        ]);

        if ($user = User::whereRaw('LOWER(email) = ?', [$email])->first()) {
            $user->notify(new GroupInvitationNotification($invitation));
        } else {
            Notification::route('mail', $email)
                ->notify(new GroupInvitationNotification($invitation, $plainToken));
        }

        return back()->with('success', 'Invitation sent.');
    }

    public function accept(Request $request, string $token)
    {
        $invitation = GroupInvitation::findByPlainToken($token);

        if (! $invitation) {
            abort(404);
        }

        return $this->completeAcceptance($request, $invitation);
    }

    public function acceptById(Request $request, GroupInvitation $invitation)
    {
        return $this->completeAcceptance($request, $invitation);
    }

    private function completeAcceptance(Request $request, GroupInvitation $invitation)
    {
        if ($invitation->accepted_at) {
            return redirect()->route('groups.index')
                ->withErrors('This invitation has already been used.');
        }

        if ($invitation->isExpired()) {
            return redirect()->route('groups.index')
                ->withErrors('This invitation has expired.');
        }

        $user = $request->user();

        if (Str::lower($user->email) !== Str::lower($invitation->email)) {
            abort(403, 'This invitation was sent to a different email address.');
        }

        $invitation->group->users()->syncWithoutDetaching([
            $user->id => ['role' => 'member'],
        ]);

        $invitation->update([
            'accepted_at' => now(),
            'token' => GroupInvitation::hashToken(Str::random(64)),
        ]);

        return redirect()->route('groups.show', $invitation->group)
            ->with('success', 'You have joined the group.');
    }
}
