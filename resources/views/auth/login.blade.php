@extends('layouts.guest')

@section('content')
    <h1 class="text-xl font-bold mb-4">Login</h1>

    @error('google')
        <p class="text-red-500 text-sm mb-4">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium">Email</label>
            <input type="email" name="email" class="border rounded p-2 w-full" required>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium">Password</label>
            <input type="password" name="password" class="border rounded p-2 w-full" required>
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between mb-4">
            <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">
                Forgot password?
            </a>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Login
        </button>

        {{-- Separator --}}
        <div class="flex items-center my-4">
            <div class="flex-grow border-t"></div>
            <span class="mx-2 text-gray-500 text-sm">or</span>
            <div class="flex-grow border-t"></div>
        </div>

        {{-- Google Login Button --}}
        <a href="{{ url('auth/google') }}"
            class="flex items-center justify-center gap-2 border border-gray-300 px-4 py-2 rounded w-full hover:bg-gray-100 transition">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google logo" class="w-5 h-5">
            <span>Sign in with Google</span>
        </a>

        <p class="mt-4 text-sm text-center">
            Don’t have an account?
            <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register here</a>.
        </p>
    </form>
@endsection