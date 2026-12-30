<?php

namespace App\Services;

use App\Exceptions\GoogleAccountLinkException;
use App\Models\User;
use Illuminate\Support\Str;

class GoogleAuthService
{
    /**
     * Resolve a local user from a verified Google identity without taking over
     * an existing password-based account.
     *
     * @param  array{id: string, email: string, name?: ?string, avatar?: ?string, email_verified?: bool}  $googleUser
     */
    public function resolveUser(array $googleUser): User
    {
        $googleId = (string) ($googleUser['id'] ?? '');
        $email = Str::lower(trim((string) ($googleUser['email'] ?? '')));
        $emailVerified = (bool) ($googleUser['email_verified'] ?? false);

        if ($googleId === '' || $email === '') {
            throw new GoogleAccountLinkException('Google did not return a usable account identity.');
        }

        if (! $emailVerified) {
            throw new GoogleAccountLinkException('Google email address is not verified.');
        }

        $user = User::where('google_id', $googleId)->first();

        if ($user) {
            $user->forceFill([
                'name' => $googleUser['name'] ?: $user->name,
                'avatar' => $googleUser['avatar'] ?? $user->avatar,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            return $user;
        }

        $existing = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($existing) {
            if ($existing->google_id && $existing->google_id !== $googleId) {
                throw new GoogleAccountLinkException('This email is already linked to a different Google account.');
            }

            if (filled($existing->password)) {
                throw new GoogleAccountLinkException('An account with this email already exists. Sign in with your password.');
            }

            $existing->forceFill([
                'name' => $googleUser['name'] ?: $existing->name,
                'google_id' => $googleId,
                'avatar' => $googleUser['avatar'] ?? $existing->avatar,
                'email_verified_at' => $existing->email_verified_at ?? now(),
            ])->save();

            return $existing;
        }

        return User::create([
            'name' => $googleUser['name'] ?: $email,
            'email' => $email,
            'google_id' => $googleId,
            'avatar' => $googleUser['avatar'] ?? null,
            'email_verified_at' => now(),
            'password' => null,
            'onboarding_completed' => false,
        ]);
    }
}
