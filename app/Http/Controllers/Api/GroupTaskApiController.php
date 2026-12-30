<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Task;
use Illuminate\Http\Request;

class GroupTaskApiController extends Controller
{
    public function store(Request $request, Group $group)
    {
        // Creating a group task through this endpoint is limited to the owner and admins.
        $this->authorize('update', $group);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
            'priority' => 'nullable|in:low,medium,high,urgent',
        ]);

        $task = $group->tasks()->create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_at' => $validated['due_at'] ?? null,
            'status' => $validated['status'] ?? 'pending',
            'priority' => $validated['priority'] ?? 'medium',
        ]);

        return response()->json($task, 201);
    }

    public function index(Request $request, Group $group)
    {
        $this->authorize('view', $group);

        $tasks = Task::where('group_id', $group->id)->orderByDesc('created_at')->get();

        return response()->json(['data' => $tasks]);
    }
}
