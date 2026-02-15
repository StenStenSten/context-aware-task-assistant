<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use GuzzleHttp\Client as GuzzleClient;
use Carbon\Carbon;

class GoogleCalendarService
{
    protected Client $client;
    protected Calendar $calendarService;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setClientId(config('services.google.client_id'));
        $this->client->setClientSecret(config('services.google.client_secret'));

        $this->client->addScope(Calendar::CALENDAR);

        $this->client->setHttpClient(new GuzzleClient(['verify' => false]));
        $this->calendarService = new Calendar($this->client);
    }

    public function setAccessToken(array $token)
    {
        if (!isset($token['access_token'])) {
            throw new \Exception('Invalid Google access token');
        }

        $this->client->setAccessToken($token);
    }
    public function listEvents($calendarId = 'primary')
    {
        try {
            return $this->calendarService->events->listEvents($calendarId, [
                'maxResults' => 250,
                'orderBy' => 'startTime',
                'singleEvents' => true,
                'timeMin' => Carbon::now()->subMonths(3)->startOfMonth()->toRfc3339String(),
                'timeMax' => Carbon::now()->addYears(1)->toRfc3339String(),
            ])->getItems();
        } catch (\Exception $e) {
            \Log::error("Google API Error for $calendarId: " . $e->getMessage());
            return [];
        }
    }
    public function listUserCalendars()
    {
        return $this->calendarService->calendarList->listCalendarList()->getItems();
    }

    public function listAllCalendarIds()
    {
        $calendarList = $this->calendarService->calendarList->listCalendarList();
        $list = [];
        foreach ($calendarList->getItems() as $calendar) {
            $list[] = [
                'id' => $calendar->getId(),
                'summary' => $calendar->getSummary(),
                'primary' => $calendar->getPrimary()
            ];
        }
        return $list;
    }
}
