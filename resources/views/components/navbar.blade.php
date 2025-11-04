<nav class="bg-white shadow p-4 flex justify-between items-center">
    <h1 class="font-bold text-lg">Context-Aware Task Assistant</h1>

    <div class="flex items-center space-x-4">
        <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
        <a href="{{ route('tasks.index') }}" class="hover:text-blue-600">Tasks</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-500 hover:underline">Logout</button>
        </form>
    </div>
</nav>