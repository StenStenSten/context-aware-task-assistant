@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">{{ $task->title }}</h1>

        <div class="bg-white rounded shadow p-6 space-y-3">
            <p><span class="font-medium">Status:</span> {{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
            <p><span class="font-medium">Priority:</span> {{ ucfirst($task->priority) }}</p>
            <p><span class="font-medium">Due:</span> {{ $task->due_at?->format('Y-m-d H:i') ?? '—' }}</p>
            @if($task->group)
                <p><span class="font-medium">Group:</span> {{ $task->group->name }}</p>
            @endif
            @if($task->description)
                <p class="text-gray-700 whitespace-pre-wrap">{{ $task->description }}</p>
            @endif
        </div>

        <div class="mt-4 flex gap-3">
            <a href="{{ route('tasks.edit', $task) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
            <a href="{{ route('tasks.index') }}" class="bg-gray-200 px-4 py-2 rounded">Back to tasks</a>
        </div>
    </div>
@endsection
