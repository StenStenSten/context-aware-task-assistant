@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-4">My Calendar Events</h1>

        @if(count($events) > 0)
            <ul class="bg-white rounded shadow p-4 space-y-2">
                @foreach($events as $event)
                    <li class="border-b pb-2">
                        <strong>Title:</strong> {{ $event['title'] ?? 'No Title' }}<br>
                        <strong>Start:</strong> {{ $event['start'] ?? 'N/A' }}<br>
                        <strong>End:</strong> {{ $event['end'] ?? 'N/A' }}<br>
                        <strong>Link:</strong>
                        @if($event['url'])
                            <a href="{{ $event['url'] }}" target="_blank">View on Google Calendar</a>
                        @else
                            N/A
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-600">No events found.</p>
        @endif
    </div>
@endsection