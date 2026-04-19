<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShoppingItem;
use App\Models\Task;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'timezone' => $user->timezone ?? 'UTC',
                'onboarding_completed' => (bool) $user->onboarding_completed,
            ],
            'counts' => [
                'pending_tasks' => Task::where('user_id', $user->id)->whereIn('status', ['pending', 'in_progress'])->count(),
                'habits' => $user->habits()->count(),
                'shopping_items_open' => ShoppingItem::where('user_id', $user->id)->where('purchased', false)->count(),
                'groups' => $user->groups()->count(),
            ],
            'google_calendar_linked' => (bool) $user->googleAccount,
        ]);
    }
}
