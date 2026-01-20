<aside class="w-64 bg-gray-800 text-white min-h-screen p-4">
    <ul class="space-y-3">
        <li><a href="{{ route('dashboard') }}" class="block p-2 hover:bg-gray-700 rounded">Dashboard</a></li>
        <li><a href="{{ route('tasks.index') }}" class="block p-2 hover:bg-gray-700 rounded">Tasks</a></li>
        <li><a href="{{ route('habits.index') }}" class="block p-2 hover:bg-gray-700 rounded">Habits</a></li>
        <li><a href="{{ route('calendar.index') }}" class="block p-2 hover:bg-gray-700 rounded">Calendar</a></li>
        <li><a href="{{ route('chat.index') }}" class="block p-2 hover:bg-gray-700 rounded">AI Chatbot</a></li>
        <li><a href="{{ route('shopping.index') }}" class="block p-2 hover:bg-gray-700 rounded">Shopping list</a></li>
        <li><a href="{{ route('groups.index') }}" class="block p-2 hover:bg-gray-700 rounded">Group</a></li>
    </ul>
</aside>