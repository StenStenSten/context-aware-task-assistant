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

        UserProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return response()->json(['success' => true]);
    }
}
