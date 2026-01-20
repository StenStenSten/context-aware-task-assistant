<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    public function index()
    {
        $groups = auth()->user()->groups;
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group = Group::create([
            'name' => $request->name,
            'owner_id' => auth()->id(),
        ]);

        $group->users()->attach(auth()->id(), ['role' => 'owner']);

        return redirect()->route('groups.show', $group);
    }

    public function show(Group $group)
    {
        $this->authorize('view', $group);

        $tasks = $group->tasks()->latest()->get();

        return view('groups.show', compact('group', 'tasks'));
    }
}
