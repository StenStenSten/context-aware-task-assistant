@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto py-6">
        <h1 class="text-2xl font-bold mb-6">Create Group</h1>

        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ route('groups.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block font-medium mb-1">Group Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2"
                        required>
                    @error('name')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('groups.index') }}" class="px-4 py-2 border rounded">
                        Cancel
                    </a>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Create
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection