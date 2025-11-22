@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Tasks</h1>

    <a href="{{ route('tasks.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Create New
        Task</a>

    @if($tasks->count())
        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Title</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Priority</th>
                    <th class="border p-2">Due At</th>
                    <th class="border p-2">AI Rank</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                    <tr>
                        <td class="border p-2">{{ $task->title }}</td>
                        <td class="border p-2">{{ ucfirst($task->status) }}</td>
                        <td class="border p-2">{{ ucfirst($task->priority) }}</td>
                        <td class="border p-2">{{ $task->due_at?->format('Y-m-d H:i') ?? '-' }}</td>
                        <td class="border p-2">{{ $task->ai_rank }}</td>
                        <td class="border p-2 flex gap-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No tasks found.</p>
    @endif
@endsection