@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Create Task</h1>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf

        <label class="block mb-2">Title</label>
        <input type="text" name="title" class="border p-2 w-full mb-3" value="{{ old('title') }}" required>

        <label class="block mb-2">Description</label>
        <textarea name="description" class="border p-2 w-full mb-3">{{ old('description') }}</textarea>

        <label class="block mb-2">Status</label>
        <select name="status" class="border p-2 w-full mb-3">
            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <label class="block mb-2">Priority</label>
        <select name="priority" class="border p-2 w-full mb-3">
            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
            <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
            <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
        </select>

        <label class="block mb-2">Due At</label>
        <input type="datetime-local" name="due_at" class="border p-2 w-full mb-3" value="{{ old('due_at') }}">

        <label class="block mb-2">Completed At</label>
        <input type="datetime-local" name="completed_at" class="border p-2 w-full mb-3" value="{{ old('completed_at') }}">

        <label class="block mb-2">Location (JSON)</label>
        <textarea name="location" class="border p-2 w-full mb-3">{{ old('location') }}</textarea>

        <label class="block mb-2">Context (JSON)</label>
        <textarea name="context" class="border p-2 w-full mb-3">{{ old('context') }}</textarea>

        <label class="block mb-2">AI Rank</label>
        <input type="number" step="0.01" name="ai_rank" class="border p-2 w-full mb-3" value="{{ old('ai_rank', 0) }}">

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Create Task</button>
    </form>
@endsection