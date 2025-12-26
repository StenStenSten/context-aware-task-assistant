<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use GuzzleHttp\Client as GuzzleClient;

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

        $this->client->setHttpClient(
            new GuzzleClient([
                'timeout' => 10,
                'connect_timeout' => 5,
            ])
        );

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
        return $this->calendarService
            ->events
            ->listEvents($calendarId, [
                'maxResults' => 100,
                'orderBy' => 'startTime',
                'singleEvents' => true,
                'timeMin' => now()->toRfc3339String(),
                'timeMax' => now()->addMonths(12)->toRfc3339String(),
            ])
            ->getItems();
    }
}