@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto py-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">My Habits</h1>

            <a href="{{ route('habits.create') }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md shadow hover:bg-blue-700">
                <i class="bi bi-plus-circle mr-2"></i> Add New Habit
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 border border-green-300 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(!$habits->count())
            <div class="text-center py-10 text-gray-500">
                <h4 class="text-xl mb-3">You don't have any habits yet.</h4>

                <a href="{{ route('habits.create') }}"
                    class="px-4 py-2 border border-blue-600 text-blue-600 rounded-md hover:bg-blue-50">
                    Start by creating your first habit
                </a>
            </div>

        @else

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($habits as $habit)
                    <div class="bg-white rounded-lg shadow p-5 flex flex-col">

                        <h4 class="text-xl font-semibold mb-2 flex items-center">
                            <i class="bi bi-check2-square text-blue-600 mr-2 text-lg"></i>
                            {{ $habit->name }}
                        </h4>

                        <span class="inline-block px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded mb-3 w-fit">
                            {{ $habit->frequency ?? '—' }}
                        </span>

                        <div class="mt-auto mb-4 space-y-2">
                            @if($habit->completions_today > 0)
                                <span class="inline-block px-3 py-1 text-sm bg-green-100 text-green-700 rounded">
                                    Logged today ({{ $habit->completions_today }}×)
                                </span>
                            @else
                                <span class="inline-block px-3 py-1 text-sm bg-gray-200 text-gray-700 rounded">
                                    Not logged today
                                </span>
                            @endif
                            @if($habit->next_suggested_at)
                                <p class="text-xs text-gray-500">Next suggestion:
                                    {{ $habit->next_suggested_at->diffForHumans() }}</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-2 items-center justify-between">

                            <form action="{{ route('habits.complete', $habit) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-sm flex items-center">
                                    <i class="bi bi-check-lg mr-1"></i> Log completion
                                </button>
                            </form>

                            <a href="{{ route('habits.show', $habit) }}"
                                class="px-3 py-1 border border-gray-400 text-gray-700 rounded hover:bg-gray-50 text-sm flex items-center">
                                <i class="bi bi-graph-up mr-1"></i> Stats
                            </a>

                            <a href="{{ route('habits.edit', $habit) }}"
                                class="px-3 py-1 border border-yellow-500 text-yellow-600 rounded hover:bg-yellow-50 text-sm flex items-center">
                                <i class="bi bi-pencil-square mr-1"></i> Edit
                            </a>

                            <form action="{{ route('habits.destroy', $habit) }}" method="POST"
                                onsubmit="return confirm('Delete this habit?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 border border-red-500 text-red-600 rounded hover:bg-red-50 text-sm flex items-center">
                                    <i class="bi bi-trash mr-1"></i> Delete
                                </button>
                            </form>

                        </div>

                    </div>
                @endforeach

            </div>

        @endif

    </div>
@endsection