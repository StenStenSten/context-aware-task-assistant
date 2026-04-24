<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HabitController extends Controller
{
    public function index()
    {
        $habits = Habit::where('user_id', Auth::id())
            ->withCount([
                'completions as completions_today' => fn ($q) => $q->whereDate('completed_at', Carbon::today()),
            ])
            ->get();

        return view('habits.index', compact('habits'));
    }

    public function create()
    {
        return view('habits.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'frequency' => 'nullable|string|max:50',
        ]);

        $validated['user_id'] = Auth::id();

        $habit = Habit::create($validated);

        if ($request->boolean('log_today')) {
            $habit->complete();
        }

        return redirect()->route('habits.index')->with('success', 'Habit created successfully.');
    }

    public function show(Habit $habit)
    {
        $this->authorize('view', $habit);

        $habit->load(['completions' => fn ($q) => $q->orderByDesc('completed_at')->limit(60)]);
        $currentStreak = $habit->currentStreak();
        $longestStreak = $habit->longestStreak();

        return view('habits.show', compact('habit', 'currentStreak', 'longestStreak'));
    }

    public function complete(Request $request, Habit $habit)
    {
        $this->authorize('update', $habit);

        $request->validate([
            'completed_at' => 'nullable|date',
        ]);

        $habit->complete(
            $request->filled('completed_at')
                ? Carbon::parse($request->input('completed_at'))
                : null
        );

        return redirect()->back()->with('success', 'Completion logged.');
    }

    public function edit(Habit $habit)
    {
        $this->authorize('update', $habit);
        return view('habits.edit', compact('habit'));
    }

    public function update(Request $request, Habit $habit)
    {
        $this->authorize('update', $habit);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'frequency' => 'nullable|string|max:100',
        ]);

        $habit->update($validated);

        return redirect()->route('habits.index')->with('success', 'Habit updated successfully.');
    }

    public function destroy(Habit $habit)
    {
        $this->authorize('delete', $habit);
        $habit->delete();

        return redirect()->route('habits.index')->with('success', 'Habit deleted successfully.');
    }
}
