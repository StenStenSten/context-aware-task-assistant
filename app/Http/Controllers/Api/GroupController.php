<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Group;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->groups()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group = Group::create([
            'name' => $data['name'],
            'owner_id' => $request->user()->id,
        ]);

        $group->users()->attach($request->user()->id, ['role' => 'owner']);

        return response()->json($group, 201);
    }

    public function show(Group $group)
    {
        $group->load('users');

        return $group;
    }
}
