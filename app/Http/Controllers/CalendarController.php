<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\GoogleTokenService;
use App\Services\GoogleCalendarService;
use App\Models\Task;
use Carbon\Carbon;

class CalendarController extends Controller
{
    // We inject the services via the constructor so they are available to all methods
    protected $tokenService;
    protected $calendarService;

    public function __construct(GoogleTokenService $tokenService, GoogleCalendarService $calendarService)
    {
        $this->tokenService = $tokenService;
        $this->calendarService = $calendarService;
    }

    /**
     * Show the calendar page
     */
    public function index()
    {
        // 1. Get the events using our helper method
        $events = $this->getCombinedEvents();

        // 2. Pass them to the view. 
        // IMPORTANT: The string 'events' must match the variable $events
        return view('calendar.index', ['events' => $events]);
    }

    /**
     * Fetch events for AJAX (if you use FullCalendar)
     */
    public function events()
    {
        return response()->json($this->getCombinedEvents());
    }

    /**
     * Helper to merge Google and Local Tasks
     */
    private function getCombinedEvents()
    {
        $allEvents = [];
        $user = Auth::user();
        if (!$user || !$user->googleAccount)
            return [];

        $tz = $user->timezone ?? 'Europe/Tallinn';

        try {
            $token = $this->tokenService->getValidAccessToken($user->googleAccount);
            $this->calendarService->setAccessToken($token);

            $calendarList = $this->calendarService->listAllCalendarIds();

            foreach ($calendarList as $cal) {
                if (str_contains($cal['summary'], 'Holidays') || str_contains($cal['summary'], 'pühad')) {
                    continue;
                }

                // Fetch events from this specific calendar
                $googleItems = $this->calendarService->listEvents($cal['id'], $tz);

                \Log::info("Fetching from {$cal['summary']} ({$cal['id']}): Found " . count($googleItems) . " events.");

                foreach ($googleItems as $event) {
                    \Log::info("  - Event: " . $event->getSummary());

                    $start = $event->getStart()->getDateTime() ?? $event->getStart()->getDate();
                    $allEvents[] = [
                        'title' => '📅 ' . ($event->getSummary() ?? 'No Title'),
                        'start' => Carbon::parse($start)->setTimezone($tz)->toIso8601String(),
                        'color' => '#4285F4',
                    ];
                }
            }
        } catch (\Exception $e) {
            \Log::error("Google Calendar Error: " . $e->getMessage());
        }

        // Add Local Tasks 
        $localTasks = Task::where('user_id', $user->id)->whereNotNull('due_at')->get();
        foreach ($localTasks as $task) {
            $allEvents[] = [
                'title' => '✅ ' . $task->title,
                'start' => $task->due_at->setTimezone($tz)->toIso8601String(),
                'color' => ($task->priority === 'high') ? '#ef4444' : '#10b981',
            ];
        }

        usort($allEvents, fn($a, $b) => strtotime($a['start']) - strtotime($b['start']));

        return $allEvents;
    }
}