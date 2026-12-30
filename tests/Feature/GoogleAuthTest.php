<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_login_creates_user_when_email_is_verified(): void
    {
        $this->fakeGoogleUser([
            'id' => 'google-1',
            'email' => 'newgoogle@example.com',
            'name' => 'Google User',
            'email_verified' => true,
        ]);

        $this->get('/auth/google/callback')->assertRedirect('/onboarding');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'newgoogle@example.com',
            'google_id' => 'google-1',
        ]);
        $this->assertDatabaseHas('google_accounts', [
            'google_id' => 'google-1',
        ]);
    }

    public function test_google_login_does_not_take_over_password_account(): void
    {
        User::factory()->create([
            'email' => 'owner@example.com',
            'password' => 'password123',
            'google_id' => null,
        ]);

        $this->fakeGoogleUser([
            'id' => 'google-2',
            'email' => 'owner@example.com',
            'name' => 'Attacker',
            'email_verified' => true,
        ]);

        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['google_id' => 'google-2']);
    }

    public function test_google_callback_without_valid_state_does_not_authenticate(): void
    {
        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('google');

        $this->assertGuest();
    }

    public function test_google_login_rejects_unverified_email(): void
    {
        $this->fakeGoogleUser([
            'id' => 'google-3',
            'email' => 'unverified@example.com',
            'name' => 'No Verify',
            'email_verified' => false,
        ]);

        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'unverified@example.com']);
    }

    /**
     * @param  array{id: string, email: string, name: string, email_verified: bool}  $attributes
     */
    private function fakeGoogleUser(array $attributes): void
    {
        $socialiteUser = (new SocialiteUser)->map([
            'id' => $attributes['id'],
            'nickname' => null,
            'name' => $attributes['name'],
            'email' => $attributes['email'],
            'avatar' => null,
        ]);
        $socialiteUser->token = 'access-token';
        $socialiteUser->refreshToken = 'refresh-token';
        $socialiteUser->expiresIn = 3600;
        $socialiteUser->user = [
            'email_verified' => $attributes['email_verified'],
        ];

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }
}
