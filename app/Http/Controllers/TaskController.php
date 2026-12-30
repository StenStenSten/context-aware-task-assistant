<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $userGroups = $user->groups()->orderBy('name')->get(['groups.id', 'groups.name']);

        $selectedGroupId = null;
        if ($request->filled('group')) {
            $gid = (int) $request->query('group');
            if ($user->groups()->where('groups.id', $gid)->exists()) {
                $selectedGroupId = $gid;
            }
        }

        return view('tasks.create', compact('userGroups', 'selectedGroupId'));
    }

    public function store(Request $request)
    {
        if ($request->input('group_id') === '' || $request->input('group_id') === null) {
            $request->merge(['group_id' => null]);
        }

        $allowedGroupIds = Auth::user()->groups()->pluck('groups.id')->all();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'group_id' => [
                'nullable',
                'integer',
                Rule::in($allowedGroupIds),
            ],
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = $validated['status'] ?? 'pending';
        $validated['priority'] = $validated['priority'] ?? 'medium';

        if (empty($validated['group_id'])) {
            $validated['group_id'] = null;
        }

        $validated['location'] = $this->parseLocation($request);

        Task::create($validated);

        if (! empty($validated['group_id'])) {
            return redirect()
                ->route('groups.show', $validated['group_id'])
                ->with('success', 'Task created successfully.');
        }

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);
        $task->load('group:id,name');

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $userGroups = Auth::user()
            ->groups()
            ->orderBy('name')
            ->get(['groups.id', 'groups.name']);

        return view('tasks.edit', compact('task', 'userGroups'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $allowedGroupIds = Auth::user()->groups()->pluck('groups.id')->all();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_at' => 'nullable|date',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'group_id' => [
                'nullable',
                'integer',
                Rule::in($allowedGroupIds),
            ],
        ]);

        $validated['location'] = $this->parseLocation($request);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    private function parseLocation(Request $request): ?array
    {
        if (! $request->filled('location')) {
            return null;
        }

        $decoded = json_decode($request->input('location'), true);
        if (! is_array($decoded) || ! isset($decoded['lat'], $decoded['lng'])) {
            return null;
        }

        $lat = filter_var($decoded['lat'], FILTER_VALIDATE_FLOAT);
        $lng = filter_var($decoded['lng'], FILTER_VALIDATE_FLOAT);

        if ($lat === false || $lng === false || $lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            return null;
        }

        return ['lat' => $lat, 'lng' => $lng];
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
