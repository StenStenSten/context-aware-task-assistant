<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Services\GoogleTokenService;
use App\Services\GoogleCalendarService;

class CalendarController extends Controller
{
    /**
     * Show calendar page
     */
    public function index(
        GoogleTokenService $tokenService,
        GoogleCalendarService $calendarService
    ) {
        $events = [];
        $account = Auth::user()->googleAccount;

        if ($account) {
            // Get valid token (with refresh handled)
            $token = $tokenService->getValidAccessToken($account);

            // Inject token into calendar service
            $calendarService->setAccessToken($token);

            // Fetch events
            foreach ($calendarService->listEvents() as $event) {
                $events[] = [
                    'title' => $event->getSummary() ?? 'No Title',
                    'start' => $event->getStart()->getDateTime()
                        ?? $event->getStart()->getDate(),
                    'end' => $event->getEnd()->getDateTime()
                        ?? $event->getEnd()->getDate(),
                    'url' => $event->getHtmlLink(),
                ];
            }
        }

        \Log::info('CalendarController@index hit');
        \Log::info('Events count: ' . count($events));


        return view('calendar.index', compact('events'));
    }

    /**
     * Fetch events for AJAX / FullCalendar
     */
    public function events(
        GoogleTokenService $tokenService,
        GoogleCalendarService $calendarService
    ) {
        $events = [];
        $account = Auth::user()->googleAccount;

        if ($account) {
            $token = $tokenService->getValidAccessToken($account);
            $calendarService->setAccessToken($token);

            foreach ($calendarService->listEvents() as $event) {
                $events[] = [
                    'title' => $event->getSummary() ?? 'No Title',
                    'start' => $event->getStart()->getDateTime()
                        ?? $event->getStart()->getDate(),
                    'end' => $event->getEnd()->getDateTime()
                        ?? $event->getEnd()->getDate(),
                    'url' => $event->getHtmlLink(),
                ];
            }
        }

        return response()->json($events);
    }
}
