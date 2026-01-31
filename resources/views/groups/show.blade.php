@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto py-6 space-y-6">

        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold">{{ $group->name }}</h1>
            <p class="text-gray-500">
                {{ $group->users->count() }} members
            </p>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-800 px-4 py-2 rounded">
                {{ $errors->first() }}
            </div>
        @endif
        <div class="mt-6 flex gap-4">
            {{-- Delete group button (owner only) --}}
            @if(auth()->id() === $group->owner_id)
                <form method="POST" action="{{ route('groups.destroy', $group) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
                        onclick="return confirm('Are you sure you want to delete this group?');">
                        Delete Group
                    </button>
                </form>
            @endif

            {{-- Leave group button (non-owner) --}}
            @if(auth()->id() !== $group->owner_id)
                <form method="POST" action="{{ route('groups.leave', $group) }}">
                    @csrf
                    <button type="submit" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400"
                        onclick="return confirm('Are you sure you want to leave this group?');">
                        Leave Group
                    </button>
                </form>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Members --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="font-semibold mb-4">Members</h2>

                <ul class="space-y-2">
                    @foreach($group->users as $user)
                        <li class="text-gray-700 flex items-center justify-between">
                            <div>
                                {{ $user->name }}

                                @if($user->id === $group->owner_id)
                                    <span class="text-xs text-blue-600">(Owner)</span>
                                @elseif($user->pivot->role === 'admin')
                                    <span class="text-xs text-green-600">(Admin)</span>
                                @endif
                            </div>

                            @if(auth()->id() === $group->owner_id && $user->id !== auth()->id())
                                <div class="flex gap-2">
                                    @if($user->pivot->role !== 'admin')
                                        <form method="POST" action="{{ route('groups.users.make-admin', [$group, $user]) }}">
                                            @csrf
                                            <button type="submit" class="text-sm text-green-600 hover:underline">Make Admin</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('groups.users.transfer-ownership', [$group, $user]) }}">
                                        @csrf
                                        <button type="submit" class="text-sm text-blue-600 hover:underline">Transfer
                                            Ownership</button>
                                    </form>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Invite --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="font-semibold mb-4">Invite a member</h2>

                @if(auth()->id() === $group->owner_id)
                    <form method="POST" action="{{ route('groups.invite.store', $group) }}" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700">
                                Email address
                            </label>

                            <input type="email" name="email" required
                                class="mt-1 block w-full rounded border-gray-300 shadow-sm" placeholder="user@example.com">
                        </div>

                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Send Invitation
                        </button>
                    </form>
                @else
                    <p class="text-gray-500 text-sm">
                        Only the group owner can invite members.
                    </p>
                @endif
            </div>

        </div>

    </div>
@endsection