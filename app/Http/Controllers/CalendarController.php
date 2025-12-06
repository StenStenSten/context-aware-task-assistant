<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {

        $events = []; // placeholder for future events

        return view('calendar.index', compact('events'));
    }

    /**
     * Fetch events (for AJAX / API)
     */
    public function events()
    {
        // Example: return JSON events
        $events = [
            [
                'title' => 'Sample Event',
                'start' => now()->toDateString(),
                'end' => now()->addDay()->toDateString(),
            ],
        ];

        return response()->json($events);
    }
}
