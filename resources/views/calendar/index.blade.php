@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-4">My Calendar</h1>

        <div id="calendar" class="bg-white rounded shadow p-4">
            <p class="text-gray-600">Your calendar will appear here.</p>
        </div>
    </div>
@endsection

@section('scripts')
    <!--include a calendar library later (like FullCalendar) -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.7/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                events: @json($events)
            });

            calendar.render();
        });
    </script>
@endsection