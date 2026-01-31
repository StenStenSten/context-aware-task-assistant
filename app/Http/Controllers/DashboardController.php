<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Habit;

class DashboardController extends Controller
{
    /**
     * Show the dashboard for the authenticated user.
     */
    public function index()
    {
        $user = Auth::user();

        // Personal tasks
        $personalTasks = $user->tasks()->latest()->get();

        // Group tasks from groups the user belongs to
        $groups = $user->groups()->with('tasks')->get();

        // Habits
        $habits = $user->habits()->get();

        // Also, if you want user tasks sorted by priority
        $tasks = $personalTasks->sortByDesc('priority');

        return view('dashboard.index', compact('tasks', 'personalTasks', 'groups', 'habits'));
    }
}
