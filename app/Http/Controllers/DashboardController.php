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

        // Fetch tasks and habits for the logged-in user
        $tasks = Task::where('user_id', $user->id)->orderBy('priority', 'desc')->get();
        $habits = Habit::where('user_id', $user->id)->get();

        return view('dashboard.index', compact('tasks', 'habits'));
    }
}
