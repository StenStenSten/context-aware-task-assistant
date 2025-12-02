<nav class="bg-gray-800 shadow p-4 flex justify-between items-center text-white">
    <h1 class="font-bold text-lg text-white">Context-Aware Task Assistant</h1>

    <div class="flex items-center space-x-8">
        @auth
            <div class="relative">
                <button id="notificationsButton" class="relative hover:text-gray-300">
                    <!-- Bell Icon -->
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5" />
                    </svg>

                    <!-- Unread badge -->
                    <span id="notifBadge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1">
                        3
                    </span>
                </button>

                <!-- Dropdown panel -->
                <div id="notificationsDropdown"
                    class="absolute right-0 mt-2 w-64 bg-white border rounded shadow-lg hidden z-50">

                    <div class="p-2 text-gray-700 border-b font-semibold">
                        Notifications
                    </div>

                    <div class="max-h-60 overflow-y-auto">

                        <!-- Example notification -->
                        <div class="px-4 py-2 hover:bg-gray-100 text-gray-700 border-b">
                            You have a new message.
                        </div>

                        <div class="px-4 py-2 hover:bg-gray-100 text-gray-700 border-b">
                            Your task was updated.
                        </div>

                        <div class="px-4 py-2 hover:bg-gray-100 text-gray-700">
                            System maintenance tomorrow.
                        </div>

                    </div>
                </div>
            </div>
            <div class="relative">
                <button id="accountButton" class="flex items-center space-x-2 hover:text-gray-300">
                    <span class="text-white">{{ auth()->user()->name }}</span>
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="accountDropdown" class="absolute right-0 mt-2 w-48 bg-white border rounded shadow-lg hidden z-50">
                    <a href="{{ route('account.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                        Account Settings
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-500 hover:bg-gray-100">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="hover:text-gray-300 text-white">Login</a>
            <a href="{{ route('register') }}" class="hover:text-gray-300 text-white">Register</a>
        @endauth
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const accountButton = document.getElementById('accountButton');
        const accountDropdown = document.getElementById('accountDropdown');

        const notifButton = document.getElementById('notificationsButton');
        const notifDropdown = document.getElementById('notificationsDropdown');

        // Toggle account dropdown
        accountButton.addEventListener('click', function (e) {
            e.stopPropagation();
            accountDropdown.classList.toggle('hidden');
            notifDropdown.classList.add('hidden');
        });

        // Toggle notifications dropdown
        notifButton.addEventListener('click', function (e) {
            e.stopPropagation();
            notifDropdown.classList.toggle('hidden');
            accountDropdown.classList.add('hidden');
        });

        // Close both when clicking outside
        document.addEventListener('click', function (e) {
            if (!accountButton.contains(e.target)) {
                accountDropdown.classList.add('hidden');
            }
            if (!notifButton.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
        });
    });
</script>