@extends('layouts.app')

@section('content')
    <div class="text-center mt-20">
        <h1 class="text-4xl font-bold mb-4">Welcome to Context-Aware Task Assistant</h1>
        <p class="text-lg text-gray-700 mb-8">Your personal assistant for managing tasks efficiently.</p>
        @guest
            <a href="{{ route('login') }}" class="bg-blue-600 text-white px-6 py-3 rounded mr-4">Login</a>
            <a href="{{ route('register') }}" class="bg-green-600 text-white px-6 py-3 rounded">Register</a>
        @else
            <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-6 py-3 rounded">Go to Dashboard</a>
        @endguest
    </div>
@endsection