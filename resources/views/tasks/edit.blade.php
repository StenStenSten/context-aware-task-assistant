@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Task</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')

        <label class="block mb-2">Title</label>
        <input type="text" name="title" class="border p-2 w-full mb-3" value="{{ old('title', $task->title) }}" required>

        <label class="block mb-2">Description</label>
        <textarea name="description" class="border p-2 w-full mb-3">{{ old('description', $task->description) }}</textarea>

        <label class="block mb-2">Status</label>
        <select name="status" class="border p-2 w-full mb-3">
            @foreach(['pending', 'in_progress', 'completed', 'cancelled'] as $status)
                <option value="{{ $status }}" {{ old('status', $task->status) == $status ? 'selected' : '' }}>
                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>

        <label class="block mb-2">Priority</label>
        <select name="priority" class="border p-2 w-full mb-3">
            @foreach(['low', 'medium', 'high', 'urgent'] as $priority)
                <option value="{{ $priority }}" {{ old('priority', $task->priority) == $priority ? 'selected' : '' }}>
                    {{ ucfirst($priority) }}
                </option>
            @endforeach
        </select>

        <label class="block mb-2">Due At</label>
        <input type="datetime-local" name="due_at" class="border p-2 w-full mb-3"
            value="{{ old('due_at', $task->due_at?->format('Y-m-d\TH:i')) }}">

        <label class="block mb-2">Completed At</label>
        <input type="datetime-local" name="completed_at" class="border p-2 w-full mb-3"
            value="{{ old('completed_at', $task->completed_at?->format('Y-m-d\TH:i')) }}">

        <label class="block mb-2">Location (JSON)</label>
        <textarea name="location"
            class="border p-2 w-full mb-3">{{ old('location', json_encode($task->location)) }}</textarea>

        <label class="block mb-2">Context (JSON)</label>
        <textarea name="context" class="border p-2 w-full mb-3">{{ old('context', json_encode($task->context)) }}</textarea>

        <label class="block mb-2">AI Rank</label>
        <input type="number" step="0.01" name="ai_rank" class="border p-2 w-full mb-3"
            value="{{ old('ai_rank', $task->ai_rank) }}">

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update Task</button>
    </form>
@endsection