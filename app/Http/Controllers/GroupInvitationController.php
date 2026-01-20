<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use App\Models\GroupInvitation;
use App\Notifications\GroupInvitationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class GroupInvitationController extends Controller
{
    public function store(Request $request, Group $group)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Already a member?
        if ($group->users()->where('email', $request->email)->exists()) {
            return back()->withErrors('User already in group.');
        }

        // Already invited?
        if (
            GroupInvitation::where('group_id', $group->id)
                ->where('email', $request->email)
                ->whereNull('accepted_at')
                ->exists()
        ) {
            return back()->withErrors('Invitation already sent.');
        }

        // Create invitation
        $invitation = GroupInvitation::create([
            'group_id' => $group->id,
            'email' => $request->email,
            'token' => Str::uuid(),
        ]);

        // 🔥 Notification logic
        if ($user = User::where('email', $request->email)->first()) {
            // Existing user → in-app notification
            $user->notify(new GroupInvitationNotification($invitation));
        } else {
            // No user → email notification
            Notification::route('mail', $request->email)
                ->notify(new GroupInvitationNotification($invitation));
        }

        return back()->with('success', 'Invitation sent.');
    }

    public function accept($token)
    {
        $invitation = GroupInvitation::where('token', $token)->firstOrFail();

        if (!auth()->check()) {
            return redirect()->route('login')
                ->with('invite_token', $token);
        }

        // Attach user to group (avoid duplicates)
        $invitation->group->users()
            ->syncWithoutDetaching(auth()->id());

        $invitation->update([
            'accepted_at' => now(),
        ]);

        return redirect()->route('groups.show', $invitation->group)
            ->with('success', 'You have joined the group.');
    }
}
