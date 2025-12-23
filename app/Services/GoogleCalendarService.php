<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;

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

        $this->calendarService = new Calendar($this->client);
    }

    public function setAccessToken(array $token)
    {
        $this->client->setAccessToken($token);
    }

    public function listEvents($calendarId = 'primary')
    {
        return $this->calendarService
            ->events
            ->listEvents($calendarId, [
                'maxResults' => 50,
                'orderBy' => 'startTime',
                'singleEvents' => true,
                'timeMin' => now()->toRfc3339String(),
            ])
            ->getItems();
    }
}