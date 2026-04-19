@extends('layouts.app')

@section('content')
    @php
        $tz = Auth::user()->timezone ?? 'Europe/Tallinn';
    @endphp

    <div class="max-w-6xl mx-auto space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600 mt-1">Hello, <span class="font-semibold text-gray-800">{{ Auth::user()->name }}</span></p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('calendar.index') }}"
                    class="inline-flex items-center px-3 py-2 rounded-lg bg-white border border-gray-200 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    📅 Calendar
                </a>
                <a href="{{ route('shopping.index') }}"
                    class="inline-flex items-center px-3 py-2 rounded-lg bg-white border border-gray-200 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    🛒 Shopping
                </a>
                <a href="{{ route('chat.index') }}"
                    class="inline-flex items-center px-3 py-2 rounded-lg bg-white border border-gray-200 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    🤖 AI Chat
                </a>
                <a href="{{ route('groups.index') }}"
                    class="inline-flex items-center px-3 py-2 rounded-lg bg-white border border-gray-200 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    👥 Groups
                </a>
            </div>
        </div>

        <section class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
                <h2 class="text-lg font-semibold text-gray-900">Upcoming</h2>
                <a href="{{ route('calendar.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Full calendar →</a>
            </div>
            <div class="p-5">
                @forelse($upcomingEvents as $event)
                    @php
                        $when = \Carbon\Carbon::parse($event['start'])->timezone($tz);
                    @endphp
                    <div class="flex items-start gap-3 py-2 border-b border-gray-50 last:border-0 last:pb-0">
                        <span class="mt-0.5 w-2 h-2 rounded-full shrink-0"
                            style="background: {{ $event['color'] ?? '#6b7280' }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-gray-900 font-medium truncate">{{ $event['title'] }}</p>
                            <p class="text-xs text-gray-500">{{ $when->format('l, M j') }} · {{ $when->format('g:i A') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No upcoming events or tasks with due dates. <a href="{{ route('tasks.create') }}"
                            class="text-blue-600 hover:underline">Add a task</a> or connect Google Calendar in your account settings.</p>
                @endforelse
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <section class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900">Your tasks</h2>
                    <a href="{{ route('tasks.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">All tasks →</a>
                </div>
                <p class="px-5 pt-2 text-xs text-gray-500">Personal = only you. Group = shared with a group.</p>
                <ul class="divide-y divide-gray-100 p-2">
                    @forelse($tasks as $task)
                        <li class="px-3 py-3 hover:bg-gray-50 rounded-lg">
                            <a href="{{ route('tasks.edit', $task) }}" class="block">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    @if ($task->group_id)
                                        <span class="text-xs font-medium text-indigo-800 bg-indigo-100 px-2 py-0.5 rounded-md"
                                            title="This task belongs to a group">
                                            Group
                                            @if ($task->group?->name)
                                                · {{ $task->group->name }}
                                            @endif
                                        </span>
                                    @else
                                        <span class="text-xs font-medium text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md"
                                            title="Not assigned to a group">
                                            Personal
                                        </span>
                                    @endif
                                </div>
                                <span class="font-medium text-gray-900">{{ $task->title }}</span>
                                @if ($task->priority)
                                    <span
                                        class="ml-2 text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">{{ $task->priority }}</span>
                                @endif
                                @if ($task->due_at)
                                    <span class="block text-xs text-gray-500 mt-1">Due
                                        {{ $task->due_at->timezone($tz)->format('M j, g:i A') }}</span>
                                @endif
                            </a>
                            @if ($task->location)
                                <div id="map-{{ $task->id }}" class="h-36 mt-2 rounded-lg overflow-hidden border border-gray-200"></div>
                            @endif
                        </li>
                    @empty
                        <li class="px-3 py-6 text-gray-500 text-sm text-center">No open tasks. <a href="{{ route('tasks.create') }}"
                                class="text-blue-600 hover:underline">Create one</a></li>
                    @endforelse
                </ul>
            </section>

            <section class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900">Shopping list</h2>
                    <a href="{{ route('shopping.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Manage →</a>
                </div>
                <ul class="divide-y divide-gray-100 p-2">
                    @forelse($shoppingItems as $item)
                        <li class="px-3 py-2 flex justify-between items-center text-gray-800">
                            <span>{{ $item->name }}</span>
                            <span class="text-sm text-gray-500">×{{ $item->quantity }}</span>
                        </li>
                    @empty
                        <li class="px-3 py-6 text-gray-500 text-sm text-center">Nothing on your list. Ask the <a href="{{ route('chat.index') }}"
                                class="text-blue-600 hover:underline">AI assistant</a> or add items on the shopping page.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <section class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900">Habits</h2>
                    <a href="{{ route('habits.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">All habits →</a>
                </div>
                <ul class="divide-y divide-gray-100 p-2">
                    @forelse($habits as $habit)
                        <li class="px-3 py-2">
                            <a href="{{ route('habits.edit', $habit) }}" class="text-blue-600 hover:underline font-medium">{{ $habit->name }}</a>
                            @if ($habit->frequency)
                                <span class="text-xs text-gray-500 ml-2">{{ $habit->frequency }}</span>
                            @endif
                        </li>
                    @empty
                        <li class="px-3 py-6 text-gray-500 text-sm text-center">No habits yet.</li>
                    @endforelse
                </ul>
            </section>

            <section class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <h2 class="text-lg font-semibold text-gray-900">Groups</h2>
                    <a href="{{ route('groups.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">View all →</a>
                </div>
                <div class="p-4 space-y-4">
                    @forelse($groups as $group)
                        <div class="rounded-lg border border-gray-100 bg-gray-50/80 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('groups.show', $group) }}"
                                    class="font-semibold text-gray-900 hover:text-blue-600">{{ $group->name }}</a>
                                @php
                                    $role = $group->pivot->role ?? null;
                                @endphp
                                @if ($role)
                                    <span class="text-xs uppercase tracking-wide text-gray-500">{{ $role }}</span>
                                @endif
                            </div>
                            @if ($group->tasks->isEmpty())
                                <p class="text-sm text-gray-500 mt-2">No open group tasks.</p>
                            @else
                                <ul class="mt-2 space-y-1 text-sm">
                                    @foreach ($group->tasks as $gtask)
                                        <li class="text-gray-700 flex justify-between gap-2">
                                            <span>{{ $gtask->title }}</span>
                                            <span class="text-gray-400 shrink-0">{{ $gtask->status }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm text-center py-4">You’re not in any groups yet. <a href="{{ route('groups.create') }}"
                                class="text-blue-600 hover:underline">Create a group</a></p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @foreach ($tasks as $task)
                @if ($task->location)
                    const loc_{{ $task->id }} = {!! json_encode($task->location) !!};
                    const map_{{ $task->id }} = L.map('map-{{ $task->id }}', {
                        scrollWheelZoom: false
                    }).setView([loc_{{ $task->id }}.lat, loc_{{ $task->id }}.lng], 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map_{{ $task->id }});
                    L.marker([loc_{{ $task->id }}.lat, loc_{{ $task->id }}.lng]).addTo(map_{{ $task->id }});
                @endif
            @endforeach
        });
    </script>
@endsection
