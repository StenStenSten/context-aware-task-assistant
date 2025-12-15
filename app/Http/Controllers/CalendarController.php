<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Services\GoogleTokenService;

class CalendarController extends Controller
{
    /**
     * Show the calendar page
     */
    public function index(GoogleTokenService $tokenService)
    {
        $account = Auth::user()->googleAccount;

        $events = [];

        if ($account) {
            $token = $tokenService->getValidAccessToken($account);

            $response = Http::withToken($token)->get(
                'https://www.googleapis.com/calendar/v3/calendars/primary/events',
                [
                    'maxResults' => 50,
                    'orderBy' => 'startTime',
                    'singleEvents' => 'true',
                    'timeMin' => now()->toIso8601String(),
                ]
            );

            if ($response->ok()) {
                foreach ($response->json()['items'] ?? [] as $event) {
                    $events[] = [
                        'title' => $event['summary'] ?? 'No Title',
                        'start' => $event['start']['dateTime'] ?? $event['start']['date'],
                        'end' => $event['end']['dateTime'] ?? $event['end']['date'],
                        'url' => $event['htmlLink'] ?? null,
                    ];
                }
            }
        }

        return view('calendar.index', compact('events'));
    }

    /**
     * Fetch events for AJAX or API
     */
    public function events(GoogleTokenService $tokenService)
    {
        $account = Auth::user()->googleAccount;

        $events = [];

        if ($account) {
            $token = $tokenService->getValidAccessToken($account);

            $response = Http::withToken($token)->get(
                'https://www.googleapis.com/calendar/v3/calendars/primary/events',
                [
                    'maxResults' => 50,
                    'orderBy' => 'startTime',
                    'singleEvents' => 'true',
                    'timeMin' => now()->toIso8601String(),
                ]
            );

            if ($response->ok()) {
                foreach ($response->json()['items'] ?? [] as $event) {
                    $events[] = [
                        'title' => $event['summary'] ?? 'No Title',
                        'start' => $event['start']['dateTime'] ?? $event['start']['date'],
                        'end' => $event['end']['dateTime'] ?? $event['end']['date'],
                        'url' => $event['htmlLink'] ?? null,
                    ];
                }
            }
        }

        return response()->json($events);
    }
}
