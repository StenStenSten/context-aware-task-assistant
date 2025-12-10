@extends('layouts.guest')

@section('content')
    <h1 class="text-xl font-bold mb-4">Register</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium">Name</label>
            <input type="text" name="name" class="border rounded p-2 w-full" value="{{ old('name') }}" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium">Email</label>
            <input type="email" name="email" class="border rounded p-2 w-full" value="{{ old('email') }}" required>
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

        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-medium">Confirm Password</label>
            <input type="password" name="password_confirmation" class="border rounded p-2 w-full" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Register</button>

        <p class="mt-4 text-sm text-center">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login here</a>.
        </p>
    </form>

    {{-- Divider --}}
    <div class="flex items-center my-6">
        <div class="flex-grow border-t"></div>
        <span class="mx-3 text-gray-500 text-sm">or</span>
        <div class="flex-grow border-t"></div>
    </div>

    {{-- Google Login/Register button --}}
    <a href="{{ url('auth/google') }}"
        class="flex items-center justify-center gap-2 border border-gray-300 px-4 py-2 rounded w-full hover:bg-gray-100 transition">
        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5">
        <span>Continue with Google</span>
    </a>

@endsection