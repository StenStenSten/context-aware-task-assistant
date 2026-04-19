<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CalendarAggregatorService
{
    public function __construct(
        protected GoogleTokenService $tokenService,
        protected GoogleCalendarService $calendarService
    ) {}

    public function getCombinedEvents(User $user): array
    {
        $tz = $user->timezone ?? 'Europe/Tallinn';
        $allEvents = [];

        if ($user->googleAccount) {
            try {
                $token = $this->tokenService->getValidAccessToken($user->googleAccount);
                $this->calendarService->setAccessToken($token);

                $calendarList = $this->calendarService->listAllCalendarIds();

                foreach ($calendarList as $cal) {
                    if (str_contains($cal['summary'], 'Holidays') || str_contains($cal['summary'], 'pühad')) {
                        continue;
                    }

                    $googleItems = $this->calendarService->listEvents($cal['id']);

                    foreach ($googleItems as $event) {
                        $start = $event->getStart()->getDateTime() ?? $event->getStart()->getDate();
                        $allEvents[] = [
                            'title' => '📅 '.($event->getSummary() ?? 'No Title'),
                            'start' => Carbon::parse($start)->setTimezone($tz)->toIso8601String(),
                            'color' => '#4285F4',
                        ];
                    }
                }
            } catch (\Exception $e) {
                Log::error('Google Calendar Error: '.$e->getMessage());
            }
        }

        $localTasks = Task::where('user_id', $user->id)->whereNotNull('due_at')->get();
        foreach ($localTasks as $task) {
            $allEvents[] = [
                'title' => '✅ '.$task->title,
                'start' => $task->due_at->setTimezone($tz)->toIso8601String(),
                'color' => ($task->priority === 'high') ? '#ef4444' : '#10b981',
            ];
        }

        usort($allEvents, fn ($a, $b) => strtotime($a['start']) - strtotime($b['start']));

        return $allEvents;
    }

    public function getUpcomingEvents(User $user, int $limit = 8): array
    {
        $now = Carbon::now($user->timezone ?? 'Europe/Tallinn');
        $events = $this->getCombinedEvents($user);

        $upcoming = array_values(array_filter($events, function (array $e) use ($now) {
            try {
                return Carbon::parse($e['start'])->greaterThanOrEqualTo($now->copy()->startOfDay());
            } catch (\Throwable) {
                return false;
            }
        }));

        return array_slice($upcoming, 0, $limit);
    }
}
