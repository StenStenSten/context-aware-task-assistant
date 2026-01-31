<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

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

    public function makeAdmin(Group $group, User $user)
    {
        $this->authorize('ownerOnly', $group);

        $group->users()->updateExistingPivot($user->id, ['role' => 'admin']);

        return back()->with('success', $user->name . ' is now an admin.');
    }

    public function transferOwnership(Group $group, User $user)
    {
        $this->authorize('ownerOnly', $group);

        $group->users()->updateExistingPivot(auth()->id(), ['role' => 'admin']);

        $group->update(['owner_id' => $user->id]);
        $group->users()->updateExistingPivot($user->id, ['role' => 'owner']);

        return back()->with('success', $user->name . ' is now the owner.');
    }

    public function destroy(Group $group)
    {
        $this->authorize('ownerOnly', $group);

        $group->delete();

        return redirect()->route('groups.index')->with('success', 'Group deleted successfully.');
    }

    public function leave(Group $group)
    {
        if ($group->owner_id === auth()->id()) {
            return back()->withErrors('Owner cannot leave the group. Transfer ownership first.');
        }

        $group->users()->detach(auth()->id());

        return redirect()->route('groups.index')->with('success', 'You have left the group.');
    }
}
