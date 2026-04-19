<?php

namespace App\Http\Controllers;

use App\Services\CalendarAggregatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function __construct(
        protected CalendarAggregatorService $calendarAggregator
    ) {}

    public function index()
    {
        $user = Auth::user();
        $events = $user ? $this->calendarAggregator->getCombinedEvents($user) : [];

        return view('calendar.index', ['events' => $events]);
    }

    public function events()
    {
        $user = Auth::user();
        if (! $user) {
            return response()->json([]);
        }

        return response()->json($this->calendarAggregator->getCombinedEvents($user));
    }
}
