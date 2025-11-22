@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">
        Hello, {{ Auth::user()->name }}!
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h2 class="text-xl font-semibold mb-2">Your Tasks</h2>
            <ul class="list-disc pl-5">
                @forelse($tasks as $task)
                    <li>
                        <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline">
                            {{ $task->title }}
                            @if($task->priority) (Priority: {{ $task->priority }}) @endif
                        </a>
                    </li>
                @empty
                    <li>No tasks yet.</li>
                @endforelse
            </ul>
        </div>

        <div>
            <h2 class="text-xl font-semibold mb-2">Your Habits</h2>
            <ul class="list-disc pl-5">
                @forelse($habits as $habit)
                    <li>
                        <a href="{{ route('habits.edit', $habit) }}" class="text-blue-600 hover:underline">
                            {{ $habit->name }}
                        </a>
                    </li>
                @empty
                    <li>No habits yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection