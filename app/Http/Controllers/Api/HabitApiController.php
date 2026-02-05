<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Habit;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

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
            'last_completed_at' => 'nullable|date',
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
}