@extends('layouts.public')

@section('content')
    <div class="relative bg-gradient-to-br from-blue-50 to-indigo-100 py-28">

        {{-- Subtle background pattern --}}
        <div
            class="absolute inset-0 opacity-20 bg-[url('https://www.toptal.com/designers/subtlepatterns/uploads/dot-grid.png')]">
        </div>

        <div class="relative max-w-4xl mx-auto text-center px-6">
            <h1 class="text-5xl font-extrabold text-gray-900 leading-tight mb-6">
                {{ config('app.name') }}
            </h1>

            <p class="text-xl text-gray-700 mb-10 max-w-2xl mx-auto">
                {{ config('app.tagline') }}
            </p>

            <div class="flex justify-center space-x-4">
                @guest
                    <a href="{{ route('login') }}"
                        class="px-8 py-3 bg-indigo-600 text-white rounded-xl text-lg font-semibold shadow-lg hover:bg-indigo-700 transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="px-8 py-3 bg-white text-indigo-600 border border-indigo-600 rounded-xl text-lg font-semibold shadow hover:bg-indigo-50 transition">
                        Register
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                        class="px-10 py-3 bg-indigo-600 text-white rounded-xl text-lg font-semibold shadow-lg hover:bg-indigo-700 transition">
                        Go to Dashboard
                    </a>
                @endguest
            </div>
        </div>
    </div>

    {{-- Feature section --}}
    <section class="max-w-6xl mx-auto py-20 px-6">
        <h2 class="text-3xl font-bold text-center mb-12">Features</h2>

        <div class="grid md:grid-cols-3 gap-10">

            <div class="p-6 rounded-xl shadow bg-white">
                <h3 class="text-xl font-semibold mb-3">AI Chat Assistant</h3>
                <p class="text-gray-600">
                    Chat with a local assistant that can answer questions and update your tasks, habits, and shopping list.
                </p>
            </div>

            <div class="p-6 rounded-xl shadow bg-white">
                <h3 class="text-xl font-semibold mb-3">Tasks and calendar</h3>
                <p class="text-gray-600">
                    Manage personal and group tasks, optional map locations, and Google Calendar events in one place.
                </p>
            </div>

            <div class="p-6 rounded-xl shadow bg-white">
                <h3 class="text-xl font-semibold mb-3">Habit Tracking</h3>
                <p class="text-gray-600">
                    Log habit completions and review current and longest streaks.
                </p>
            </div>

        </div>
    </section>
@endsection