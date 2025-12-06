@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Create Habit</h1>

        <form action="{{ route('habits.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Habit Name -->
            <div>
                <label for="name" class="block font-medium text-gray-700 mb-1">Habit Name</label>
                <input type="text" name="name" id="name"
                    class="w-full px-4 py-2 border rounded-md focus:ring focus:ring-blue-300" value="{{ old('name') }}"
                    required>
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Frequency -->
            <div>
                <label for="frequency" class="block font-medium text-gray-700 mb-1">Frequency</label>
                <select name="frequency" id="frequency"
                    class="w-full px-4 py-2 border rounded-md focus:ring focus:ring-blue-300">
                    <option value="daily" {{ old('frequency') == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="weekly" {{ old('frequency') == 'weekly' ? 'selected' : '' }}>Once a week</option>
                    <option value="2/week" {{ old('frequency') == '2/week' ? 'selected' : '' }}>Twice a week</option>
                    <option value="monthly" {{ old('frequency') == 'monthly' ? 'selected' : '' }}>Once a month</option>
                    <option value="custom" {{ old('frequency') == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
            </div>

            <!-- Completed Today -->
            <div class="flex items-center space-x-2">
                <input type="checkbox" name="completed_today" id="completed_today" class="h-4 w-4 border-gray-300 rounded"
                    value="1" {{ old('completed_today') ? 'checked' : '' }}>
                <label for="completed_today" class="text-gray-700">Completed Today?</label>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Create Habit
                </button>

                <a href="{{ route('habits.index') }}" class="px-6 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection