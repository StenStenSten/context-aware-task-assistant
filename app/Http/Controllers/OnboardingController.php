<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserProfile;
use App\Notifications\OnboardingIncomplete;

class OnboardingController extends Controller
{
    public function index()
    {
        return view('onboarding');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'workHours' => 'required|string|max:255',
            'productivityTime' => 'required|string|max:255',
            'notificationPreference' => 'required|string|max:255',
            'useLocation' => 'required|boolean',
            'habits' => 'nullable|array',
        ]);

        // Save or update user profile
        UserProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                ...$validated,
                'habits' => $validated['habits'] ?? [],
            ]
        );

        $user = auth()->user();

        // ✅ Mark onboarding as completed
        $user->update([
            'onboarding_completed' => true,
        ]);

        // ✅ Remove onboarding notification
        $user->notifications()
            ->where('type', OnboardingIncomplete::class)
            ->delete();

        return response()->json(['success' => true]);
    }
}
