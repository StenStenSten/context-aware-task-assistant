@extends('layouts.guest')

@section('content')
    <h1 class="text-xl font-bold mb-4">Reset Password</h1>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <!-- Include the token from the URL -->
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ request()->email }}">

        <div class="mb-4">
            <label for="password" class="block text-sm font-medium">New Password</label>
            <input id="password" type="password" name="password" class="border rounded p-2 w-full" required>
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-medium">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="border rounded p-2 w-full"
                required>
            @error('password_confirmation')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">
            Reset Password
        </button>
    </form>
@endsection