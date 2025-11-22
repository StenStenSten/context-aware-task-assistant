<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habit;
use Illuminate\Support\Facades\Auth;

class HabitController extends Controller
{
    public function index()
    {
        $habits = Habit::where('user_id', Auth::id())->get();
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
            'frequency' => 'nullable|string|max:100', // e.g., daily, weekly
            'completed_today' => 'boolean',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['completed_today'] = $validated['completed_today'] ?? false;

        Habit::create($validated);

        return redirect()->route('habits.index')->with('success', 'Habit created successfully.');
    }

    public function show(Habit $habit)
    {
        $this->authorize('view', $habit);
        return view('habits.show', compact('habit'));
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
            'completed_today' => 'boolean',
        ]);

        $validated['completed_today'] = $validated['completed_today'] ?? false;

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
