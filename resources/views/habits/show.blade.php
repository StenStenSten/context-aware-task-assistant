@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold">{{ $habit->name }}</h1>
                @if($habit->frequency)
                    <p class="text-gray-600 mt-1">{{ $habit->frequency }}</p>
                @endif
            </div>
            <a href="{{ route('habits.index') }}" class="text-blue-600 hover:underline text-sm">← All habits</a>
        </div>

        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 border border-green-300 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-sm text-gray-500">Current streak</p>
                <p class="text-3xl font-bold text-blue-600">{{ $currentStreak }}</p>
                <p class="text-xs text-gray-400">consecutive days</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-sm text-gray-500">Best streak</p>
                <p class="text-3xl font-bold text-gray-800">{{ $longestStreak }}</p>
                <p class="text-xs text-gray-400">all time</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <p class="text-sm text-gray-500">Last logged</p>
                <p class="text-lg font-semibold text-gray-800">
                    {{ $habit->last_completed_at ? $habit->last_completed_at->diffForHumans() : '—' }}</p>
            </div>
        </div>

        <form action="{{ route('habits.complete', $habit) }}" method="POST" class="mb-8 flex flex-wrap gap-3 items-end">
            @csrf
            <div>
                <label for="completed_at" class="block text-sm font-medium text-gray-700 mb-1">Time (optional)</label>
                <input type="datetime-local" name="completed_at" id="completed_at"
                    class="px-3 py-2 border rounded-md text-sm">
            </div>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                Log completion
            </button>
        </form>

        <h2 class="text-lg font-semibold mb-3">Recent completions</h2>
        @if($habit->completions->isEmpty())
            <p class="text-gray-500 text-sm">No completions yet. Use the button above or log from the habits list.</p>
        @else
            <ul class="bg-white rounded-lg shadow divide-y divide-gray-100">
                @foreach($habit->completions as $c)
                    <li class="px-4 py-3 text-sm flex justify-between">
                        <span>{{ $c->completed_at->timezone(config('app.timezone'))->format('M j, Y g:i A') }}</span>
                        <span class="text-gray-400">{{ $c->completed_at->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        <p class="mt-8">
            <a href="{{ route('habits.edit', $habit) }}" class="text-yellow-600 hover:underline">Edit habit</a>
        </p>
    </div>
@endsection
