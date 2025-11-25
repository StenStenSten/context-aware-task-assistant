<nav class="bg-gray-800 shadow p-4 flex justify-between items-center text-white">
    <h1 class="font-bold text-lg text-white">Context-Aware Task Assistant</h1>

    <div class="flex items-center space-x-4">
        @auth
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
        const button = document.getElementById('accountButton');
        const dropdown = document.getElementById('accountDropdown');

        button.addEventListener('click', function () {
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function (e) {
            if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });
</script>