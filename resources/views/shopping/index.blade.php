@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow mt-6">
        <h1 class="text-2xl font-bold mb-4">Shopping List</h1>

        <!-- Add Item Form -->
        <form action="{{ route('shopping.store') }}" method="POST" class="mb-4 flex gap-2">
            @csrf
            <input type="text" name="name" placeholder="Item name" class="border p-2 rounded flex-1" required
                autocomplete="off">
            <input type="number" name="quantity" value="1" min="1" class="border p-2 w-20 rounded" required>
            <button type="submit" class="bg-blue-500 text-white px-4 rounded">Add</button>
        </form>

        <!-- Shopping Items -->
        <ul>
            @foreach ($items as $item)
                <li
                    class="flex justify-between items-center mb-2 p-2 border rounded {{ $item->purchased ? 'line-through text-gray-400' : '' }}">
                    <div>{{ $item->name }} (x{{ $item->quantity }})</div>
                    <div class="flex gap-2">
                        <form action="{{ route('shopping.toggle', $item) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="text-white px-2 rounded {{ $item->purchased ? 'bg-yellow-500' : 'bg-green-500' }}">
                                {{ $item->purchased ? 'Uncheck' : 'Bought' }}
                            </button>
                        </form>

                        <form action="{{ route('shopping.destroy', $item) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-2 rounded">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
@endsection