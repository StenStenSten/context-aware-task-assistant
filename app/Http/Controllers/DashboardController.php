<?php

namespace App\Http\Controllers;

use App\Models\ShoppingItem;
use App\Services\CalendarAggregatorService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        protected CalendarAggregatorService $calendarAggregator
    ) {}

    public function index()
    {
        $user = Auth::user();

        $personalTasks = $user->tasks()
            ->with('group:id,name')
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")
            ->orderBy('due_at')
            ->limit(15)
            ->get();

        $groups = $user->groups()->with(['tasks' => function ($q) {
            $q->whereIn('status', ['pending', 'in_progress'])->orderBy('due_at')->limit(8);
        }])->orderBy('name')->get();

        $habits = $user->habits()->orderBy('name')->limit(12)->get();

        $shoppingItems = ShoppingItem::where('user_id', $user->id)
            ->where('purchased', false)
            ->orderByDesc('updated_at')
            ->limit(12)
            ->get();

        $upcomingEvents = $this->calendarAggregator->getUpcomingEvents($user, 8);

        $tasks = $personalTasks;

        return view('dashboard.index', compact(
            'tasks',
            'personalTasks',
            'groups',
            'habits',
            'shoppingItems',
            'upcomingEvents'
        ));
    }
}
