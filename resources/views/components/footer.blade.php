<footer class="bg-gray-900 text-gray-300 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div>
                <h2 class="text-white text-lg font-semibold mb-4">About</h2>
                <p class="text-sm text-gray-400">
                    {{ config('app.name') }} — {{ config('app.tagline') }}
                </p>
            </div>

            <div>
                <h2 class="text-white text-lg font-semibold mb-4">Quick Links</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('welcome') }}" class="hover:text-white">Home</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white">Dashboard</a></li>
                        <li><a href="{{ route('tasks.index') }}" class="hover:text-white">Tasks</a></li>
                        <li><a href="{{ route('habits.index') }}" class="hover:text-white">Habits</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="hover:text-white">Login</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white">Register</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h2 class="text-white text-lg font-semibold mb-4">Support</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('helpcenter.index') }}" class="hover:text-white">Help Center</a></li>
                    @if (filled(config('app.contact_email')))
                        <li>
                            Email:
                            <a href="mailto:{{ config('app.contact_email') }}" class="hover:text-white">
                                {{ config('app.contact_email') }}
                            </a>
                        </li>
                    @endif
                    @if (filled(config('app.author_url')))
                        <li>
                            <a href="{{ config('app.author_url') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white">
                                Project page
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

        </div>

        <hr class="border-gray-700 my-8">

        <div class="flex flex-col md:flex-row items-center justify-between text-sm text-gray-500">
            <p>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            @if (filled(config('app.author_name')))
                <p class="text-center md:text-right">
                    @if (filled(config('app.author_url')))
                        <a href="{{ config('app.author_url') }}" target="_blank" rel="noopener noreferrer"
                            class="text-blue-400 hover:underline">{{ config('app.author_name') }}</a>
                    @else
                        {{ config('app.author_name') }}
                    @endif
                </p>
            @endif
        </div>
    </div>
</footer>
