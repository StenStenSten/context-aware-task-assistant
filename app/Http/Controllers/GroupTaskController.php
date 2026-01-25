<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;

class GroupTaskController extends Controller
{
    public function store(Request $request, Group $group)
    {
        $this->authorize('view', $group);

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $group->tasks()->create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        return back();
    }
}
