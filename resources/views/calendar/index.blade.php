@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6 italic">Personal Calendar</h1>

        <div class="grid gap-4">
            @forelse($events as $event)
                <div class="bg-white rounded-lg shadow-sm p-4 border-l-4" style="border-color: {{ $event['color'] ?? '#ddd' }}">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">{{ $event['title'] }}</h3>
                            <p class="text-sm text-gray-600">
                                <strong>Start:</strong> {{ \Carbon\Carbon::parse($event['start'])->format('M d, Y h:i A') }}
                            </p>
                        </div>

                        @if(!empty($event['url']))
                            <a href="{{ $event['url'] }}" target="_blank"
                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View in Google →
                            </a>
                        @else
                            <span class="text-xs py-1 px-2 bg-gray-100 rounded text-gray-500 italic">Local Task</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-xl p-12 text-center">
                    <p class="text-gray-500">No events or tasks found for this period.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection