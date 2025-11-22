<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserProfile;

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

        // Convert habits array to JSON for database
        $validated['habits'] = $validated['habits'] ? json_encode($validated['habits']) : json_encode([]);

        // Save or update user profile
        \App\Models\UserProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        // Mark onboarding as completed
        $user = auth()->user();
        $user->onboarding_completed = true;
        $user->save();

        return response()->json(['success' => true]);
    }
}
