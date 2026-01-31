@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
    <h1 class="text-2xl font-bold mb-6">
        Hello, {{ Auth::user()->name }}!
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h2 class="text-xl font-semibold mb-2">Your Tasks</h2>
            <ul class="list-disc pl-5">
                @forelse($tasks as $task)
                    <li class="mb-4">
                        <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline font-semibold">
                            {{ $task->title }}
                            @if($task->priority) (Priority: {{ $task->priority }}) @endif
                        </a>

                        @if($task->location)
                            <div id="map-{{ $task->id }}" style="height: 150px; margin-top: 0.5rem;"></div>
                        @endif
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

    {{-- Group tasks --}}
    @foreach($groups as $group)
        <div class="mb-6">
            <h2 class="font-semibold">{{ $group->name }}</h2>
            @if($group->tasks->isEmpty())
                <p class="text-gray-500">No tasks in this group</p>
            @else
                <ul class="ml-4 mt-2 space-y-1">
                    @foreach($group->tasks as $task)
                        <li>{{ $task->title }}
                            <span class="text-gray-400 text-xs">({{ $task->status }})</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endforeach

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @foreach($tasks as $task)
                @if($task->location)
                    const loc_{{ $task->id }} = {!! json_encode($task->location) !!};
                    const map_{{ $task->id }} = L.map('map-{{ $task->id }}', { scrollWheelZoom: false }).setView([loc_{{ $task->id }}.lat, loc_{{ $task->id }}.lng], 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map_{{ $task->id }});
                    L.marker([loc_{{ $task->id }}.lat, loc_{{ $task->id }}.lng]).addTo(map_{{ $task->id }});
                @endif
            @endforeach
                        });
    </script>
@endsection