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

        <label class="block mb-2">Assign to Group (optional)</label>
        <select name="group_id" class="border p-2 w-full mb-3">
            <option value="" {{ old('group_id', $task->group_id) ? '' : 'selected' }}>No group</option>
            @foreach(($userGroups ?? collect()) as $group)
                <option value="{{ $group->id }}" {{ (string) old('group_id', $task->group_id) === (string) $group->id ? 'selected' : '' }}>
                    {{ $group->name }}
                </option>
            @endforeach
        </select>

        <label class="block mb-2">Due At</label>
        <input type="datetime-local" name="due_at" class="border p-2 w-full mb-3"
            value="{{ old('due_at', $task->due_at?->format('Y-m-d\TH:i')) }}">

        <!-- Location Map -->
        <label class="block mb-2">Location (optional)</label>
        <button type="button" id="toggleMap" class="bg-gray-300 px-3 py-1 rounded mb-2">
            Select Location
        </button>
        <div id="taskMap" style="height: 300px; display: none;" class="mb-3"></div>
        <input type="hidden" name="location" id="locationInput" value="{{ old('location', json_encode($task->location)) }}">

        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Update Task</button>
    </form>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('toggleMap');
            const mapDiv = document.getElementById('taskMap');
            let map, marker;

            toggleBtn.addEventListener('click', () => {
                mapDiv.style.display = 'block';
                toggleBtn.style.display = 'none';

                if (!map) {
                    map = L.map('taskMap').setView([0, 0], 2);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);

                    L.Control.geocoder({ defaultMarkGeocode: false })
                        .on('markgeocode', function (e) {
                            const latlng = e.geocode.center;
                            if (marker) marker.setLatLng(latlng);
                            else marker = L.marker(latlng).addTo(map);
                            map.setView(latlng, 13);
                            document.getElementById('locationInput').value = JSON.stringify({ lat: latlng.lat, lng: latlng.lng });
                        })
                        .addTo(map);

                    map.on('click', function (e) {
                        if (marker) marker.setLatLng(e.latlng);
                        else marker = L.marker(e.latlng).addTo(map);
                        document.getElementById('locationInput').value = JSON.stringify({ lat: e.latlng.lat, lng: e.latlng.lng });
                    });

                    // Load existing location if available
                    const existing = document.getElementById('locationInput').value;
                    if (existing) {
                        const loc = JSON.parse(existing);
                        marker = L.marker([loc.lat, loc.lng]).addTo(map);
                        map.setView([loc.lat, loc.lng], 13);
                    }
                }
            });
        });
    </script>
@endsection