<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;

class GroupTaskController extends Controller
{
    public function store(Request $request, Group $group)
    {
        $this->authorize('update', $group); // Only owner/admin

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
            'priority' => 'nullable|in:low,medium,high,urgent',
        ]);

        $group->tasks()->create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description ?? null,
            'due_at' => $request->due_at ?? null,
            'status' => $request->status ?? 'pending',
            'priority' => $request->priority ?? 'medium',
        ]);

        return back()->with('success', 'Task added to group.');
    }
}
