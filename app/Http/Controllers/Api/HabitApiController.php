<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Habit;
use App\Support\GeoDistance;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class HabitApiController extends Controller
{
    use AuthorizesRequests;

    private const DEFAULT_RADIUS_M = 100;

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
            'radius_m' => 'nullable|integer|min:25|max:5000',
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
            'radius_m' => 'nullable|integer|min:25|max:5000',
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

        $hasPosition = isset($validated['lat'], $validated['lng'])
            && $validated['lat'] !== null
            && $validated['lng'] !== null;

        $effectiveRadius = $habit->radius_m ?? self::DEFAULT_RADIUS_M;

        $hasAnchor = $habit->lat !== null && $habit->lng !== null;

        if ($hasAnchor) {
            if (! $hasPosition) {
                return response()->json([
                    'message' => 'Location is required to check in to this habit.',
                ], 422);
            }

            $lat = (float) $validated['lat'];
            $lng = (float) $validated['lng'];

            $distance = GeoDistance::metersBetween(
                (float) $habit->lat,
                (float) $habit->lng,
                $lat,
                $lng,
            );

            if ($distance > $effectiveRadius) {
                return response()->json([
                    'message' => 'Too far from this habit\'s saved location for check-in.',
                    'distance_m' => (int) round($distance),
                    'radius_m' => $effectiveRadius,
                ], 422);
            }
        } elseif ($hasPosition) {
            $habit->lat = $validated['lat'];
            $habit->lng = $validated['lng'];
            $habit->save();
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
