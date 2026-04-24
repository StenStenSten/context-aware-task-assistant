<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Habit;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class HabitApiController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $habits = Habit::where('user_id', $request->user()->id)->get();
        return response()->json($habits);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'nullable|string|max:100',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'context' => 'nullable|array',
        ]);

        $validated['user_id'] = $request->user()->id;
        $habit = Habit::create($validated);

        return response()->json($habit, 201);
    }

    public function show(Habit $habit, Request $request)
    {
        $this->authorize('view', $habit);
        return response()->json($habit);
    }

    public function update(Request $request, Habit $habit)
    {
        $this->authorize('update', $habit);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'nullable|string|max:100',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'context' => 'nullable|array',
        ]);

        $habit->update($validated);

        return response()->json($habit);
    }

    public function destroy(Habit $habit)
    {
        $this->authorize('delete', $habit);
        $habit->delete();
        return response()->json(['message' => 'Habit deleted']);
    }

    public function complete(Request $request, Habit $habit)
    {
        $this->authorize('update', $habit);

        $validated = $request->validate([
            'completed_at' => 'nullable|date',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        if (array_key_exists('lat', $validated)) {
            $habit->lat = $validated['lat'];
        }
        if (array_key_exists('lng', $validated)) {
            $habit->lng = $validated['lng'];
        }

        $habit->complete(
            ! empty($validated['completed_at'] ?? null)
                ? Carbon::parse($validated['completed_at'])
                : null
        );

        $habit = $habit->fresh();

        return response()->json([
            'habit' => $habit,
            'current_streak' => $habit->currentStreak(),
            'longest_streak' => $habit->longestStreak(),
        ]);
    }
}