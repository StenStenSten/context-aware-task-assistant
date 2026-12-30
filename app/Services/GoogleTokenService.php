<?php

namespace App\Services;

use App\Models\GoogleAccount;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GoogleTokenService
{
    public function getValidAccessToken(GoogleAccount $account): array
    {
        if ($account->token_expires_at->isFuture()) {
            return [
                'access_token' => $account->access_token,
                'expires_in' => $account->token_expires_at->diffInSeconds(now()),
            ];
        }

        $response = Http::asForm()->post(
            'https://oauth2.googleapis.com/token',
            [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'refresh_token' => $account->refresh_token,
                'grant_type' => 'refresh_token',
            ]
        );

        if (! $response->ok() || ! isset($response['access_token'], $response['expires_in'])) {
            throw new RuntimeException('Unable to refresh Google access token.');
        }

        $data = $response->json();

        $account->update([
            'access_token' => $data['access_token'],
            'token_expires_at' => now()->addSeconds($data['expires_in']),
        ]);

        return [
            'access_token' => $data['access_token'],
            'expires_in' => $data['expires_in'],
        ];
    }
}
