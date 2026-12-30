<?php

namespace App\Http\Controllers;

use App\Exceptions\GoogleAccountLinkException;
use App\Models\GoogleAccount;
use App\Models\User;
use App\Services\GoogleAuthService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function __construct(
        protected GoogleAuthService $googleAuth
    ) {}

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended($this->postAuthRedirect());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'onboarding_completed' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('onboarding.start'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('login'));
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes([
                'https://www.googleapis.com/auth/calendar',
                'https://www.googleapis.com/auth/calendar.events',
            ])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent select_account',
            ])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors([
                'google' => 'Unable to login using Google. Please try again.',
            ]);
        }

        $raw = $googleUser->user ?? [];
        $emailVerified = (bool) ($raw['email_verified'] ?? $raw['verified_email'] ?? false);

        try {
            $user = $this->googleAuth->resolveUser([
                'id' => (string) $googleUser->getId(),
                'email' => (string) $googleUser->getEmail(),
                'name' => $googleUser->getName(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified' => $emailVerified,
            ]);
        } catch (GoogleAccountLinkException $e) {
            return redirect()->route('login')->withErrors([
                'google' => $e->getMessage(),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        $user->googleAccount()->updateOrCreate(
            ['google_id' => $googleUser->getId()],
            [
                'access_token' => $googleUser->token,
                'refresh_token' => $googleUser->refreshToken
                    ?? optional($user->googleAccount)->refresh_token,
                'token_expires_at' => Carbon::now()->addSeconds($googleUser->expiresIn ?? 3600),
            ]
        );

        return redirect()->intended($this->postAuthRedirect());
    }

    private function postAuthRedirect(): string
    {
        return Auth::user()?->onboarding_completed
            ? route('dashboard')
            : route('onboarding.start');
    }
}
