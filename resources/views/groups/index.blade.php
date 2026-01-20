@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Your Groups</h1>

            <a href="{{ route('groups.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + Create Group
            </a>
        </div>

        @if($groups->isEmpty())
            <div class="bg-white p-6 rounded shadow text-gray-600">
                You are not part of any groups yet.
            </div>
        @else
            <div class="bg-white rounded shadow divide-y">
                @foreach($groups as $group)
                    <a href="{{ route('groups.show', $group) }}" class="block px-6 py-4 hover:bg-gray-50">
                        <div class="font-semibold">{{ $group->name }}</div>
                        <div class="text-sm text-gray-500">
                            {{ $group->users_count ?? $group->users->count() }} members
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection