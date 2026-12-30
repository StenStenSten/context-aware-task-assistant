<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\GoogleAccountLinkException;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GoogleAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        protected GoogleAuthService $googleAuth
    ) {}

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! $user->password || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }

    public function account(Request $request)
    {
        return response()->json($request->user());
    }

    public function updateAccount(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'last_lat' => 'nullable|required_with:last_lng|numeric|between:-90,90',
            'last_lng' => 'nullable|required_with:last_lat|numeric|between:-180,180',
        ]);

        if ($request->has('name')) {
            $user->name = $request->name;
        }

        if ($request->has('email')) {
            $user->email = $request->email;
        }

        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        if ($request->has('last_lat')) {
            $user->last_lat = $request->input('last_lat');
        }

        if ($request->has('last_lng')) {
            $user->last_lng = $request->input('last_lng');
        }

        $user->save();

        return response()->json($user);
    }

    public function googleLogin(Request $request)
    {
        $request->validate([
            'id_token' => 'required|string',
        ]);

        $googleResponse = Http::get(
            'https://oauth2.googleapis.com/tokeninfo',
            ['id_token' => $request->id_token]
        );

        if (! $googleResponse->ok()) {
            return response()->json(['message' => 'Invalid Google token'], 401);
        }

        $googleUser = $googleResponse->json();
        $allowedAudiences = array_filter([
            config('services.google.android_client_id'),
            config('services.google.client_id'),
        ]);

        if (! in_array($googleUser['aud'] ?? null, $allowedAudiences, true)) {
            return response()->json(['message' => 'Invalid token audience'], 401);
        }

        try {
            $user = $this->googleAuth->resolveUser([
                'id' => (string) ($googleUser['sub'] ?? ''),
                'email' => (string) ($googleUser['email'] ?? ''),
                'name' => $googleUser['name'] ?? ($googleUser['email'] ?? null),
                'avatar' => $googleUser['picture'] ?? null,
                'email_verified' => filter_var($googleUser['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ]);
        } catch (GoogleAccountLinkException $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }
}
