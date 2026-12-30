<nav class="bg-gray-800 shadow p-4 flex justify-between items-center text-white">
    <h1 class="font-bold text-lg truncate min-w-0 pr-4">{{ config('app.name') }}</h1>

    <div class="flex items-center space-x-8">
        @auth
            {{-- Notifications --}}
            <div class="relative">
                <button id="notificationsButton" class="relative hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11
                                             a6.002 6.002 0 00-4-5.659V5
                                             a2 2 0 10-4 0v.341
                                             C7.67 6.165 6 8.388 6 11v3.159
                                             c0 .538-.214 1.055-.595 1.436L4 17h5" />
                    </svg>

                    @if($navbarUnreadCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1">
                            {{ $navbarUnreadCount }}
                        </span>
                    @endif
                </button>

                {{-- Dropdown --}}
                <div id="notificationsDropdown"
                    class="absolute right-0 mt-2 w-72 bg-white border rounded shadow-lg hidden z-50">

                    <div class="p-2 text-gray-700 border-b font-semibold">
                        Notifications
                    </div>

                    <div class="max-h-60 overflow-y-auto">
                        @forelse($navbarNotifications as $notification)
                            <div data-notification-id="{{ $notification->id }}"
                                class="notification-item px-4 py-2 text-sm border-b
                                                        {{ is_null($notification->read_at) ? 'bg-gray-50 font-medium' : 'text-gray-600' }}">

                                <div class="text-gray-800">
                                    {{ $notification->data['title'] ?? 'Notification' }}
                                </div>

                                <div class="text-gray-600 text-xs">
                                    {{ $notification->data['message'] ?? '' }}
                                </div>

                                @if(($notification->data['type'] ?? $notification->data['key'] ?? null) === 'onboarding_incomplete')
                                    <a href="{{ route('onboarding.start') }}"
                                        class="inline-block mt-2 text-xs text-blue-600 hover:underline">
                                        Complete onboarding →
                                    </a>
                                @elseif(($notification->data['type'] ?? null) === 'group_invitation' && !empty($notification->data['invitation_id']))
                                    <a href="{{ route('group-invitations.accept-id', $notification->data['invitation_id']) }}"
                                        class="inline-block mt-2 text-xs text-blue-600 hover:underline">
                                        Accept invitation →
                                    </a>
                                @elseif(($notification->data['type'] ?? null) === 'group_invitation' && !empty($notification->data['token']))
                                    <a href="{{ route('group-invitations.accept', $notification->data['token']) }}"
                                        class="inline-block mt-2 text-xs text-blue-600 hover:underline">
                                        Accept invitation →
                                    </a>
                                @endif
                            </div>
                        @empty
                            <div class="px-4 py-4 text-sm text-gray-500 text-center">
                                No notifications
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Account --}}
            <div class="relative">
                <button id="accountButton" class="flex items-center space-x-2 hover:text-gray-300">
                    <span>{{ auth()->user()->name }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const accountButton = document.getElementById('accountButton');
        const accountDropdown = document.getElementById('accountDropdown');
        const notifButton = document.getElementById('notificationsButton');
        const notifDropdown = document.getElementById('notificationsDropdown');

        accountButton?.addEventListener('click', e => {
            e.stopPropagation();
            accountDropdown.classList.toggle('hidden');
            notifDropdown.classList.add('hidden');
        });

        notifButton?.addEventListener('click', e => {
            e.stopPropagation();
            notifDropdown.classList.toggle('hidden');
            accountDropdown.classList.add('hidden');
        });

        document.addEventListener('click', () => {
            accountDropdown?.classList.add('hidden');
            notifDropdown?.classList.add('hidden');
        });

        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', async (e) => {
                if (e.target.tagName === 'A') return;

                const id = item.dataset.notificationId;

                await fetch(`/notifications/${id}/read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                item.classList.remove('bg-gray-50', 'font-medium');
                item.classList.add('text-gray-600');
            });
        });
        const badge = document.getElementById('notifBadge');

        if (badge) {
            badge.classList.add('transition', 'duration-300');
        }

        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', async () => {
                if (!badge) return;

                let count = parseInt(badge.textContent);
                if (count > 1) {
                    badge.textContent = count - 1;
                } else {
                    badge.remove();
                }
            });
        });
    });
</script>