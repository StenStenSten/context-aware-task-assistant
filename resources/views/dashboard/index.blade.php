@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">My Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Task</a>
    </div>

    <div id="react-task-list"></div> {{-- React renders task list here --}}
@endsection