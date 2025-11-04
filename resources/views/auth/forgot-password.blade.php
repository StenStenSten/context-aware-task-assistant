@extends('layouts.guest')

@section('content')
    <h1 class="text-xl font-bold mb-4">Forgot Password</h1>

    <p class="text-sm text-gray-600 mb-4">
        Enter your email address below and we’ll send you a link to reset your password.
    </p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium">Email</label>
            <input type="email" name="email" class="border rounded p-2 w-full" required>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Send Reset Link
        </button>

        <p class="mt-4 text-sm text-center">
            Remember your password?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login here</a>.
        </p>
    </form>
@endsection