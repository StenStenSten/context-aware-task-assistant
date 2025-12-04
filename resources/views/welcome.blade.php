@extends('layouts.public')

@section('content')
    <div class="relative bg-gradient-to-br from-blue-50 to-indigo-100 py-28">

        {{-- Subtle background pattern --}}
        <div
            class="absolute inset-0 opacity-20 bg-[url('https://www.toptal.com/designers/subtlepatterns/uploads/dot-grid.png')]">
        </div>

        <div class="relative max-w-4xl mx-auto text-center px-6">
            <h1 class="text-5xl font-extrabold text-gray-900 leading-tight mb-6">
                Your Smart <span class="text-indigo-600">Context-Aware</span><br>
                Task Assistant
            </h1>

            <p class="text-xl text-gray-700 mb-10 max-w-2xl mx-auto">
                Track tasks, manage habits, and get AI-powered insights tailored to your daily context.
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
                    Get personalized suggestions, explanations, and support with your daily tasks.
                </p>
            </div>

            <div class="p-6 rounded-xl shadow bg-white">
                <h3 class="text-xl font-semibold mb-3">Context-Aware Tasks</h3>
                <p class="text-gray-600">
                    Your tasks react to your location, schedule, and habits for smarter productivity.
                </p>
            </div>

            <div class="p-6 rounded-xl shadow bg-white">
                <h3 class="text-xl font-semibold mb-3">Habit Tracking</h3>
                <p class="text-gray-600">
                    Build better routines with intelligent reminders and progress insights.
                </p>
            </div>

        </div>
    </section>
@endsection