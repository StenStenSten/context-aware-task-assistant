<footer class="bg-gray-900 text-gray-300 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            <!-- About -->
            <div>
                <h2 class="text-white text-lg font-semibold mb-4">About</h2>
                <p class="text-sm text-gray-400">
                    Context-Aware Task Assistant helps you organize your tasks intelligently based on your context,
                    time, and habits — so you can focus on what truly matters.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h2 class="text-white text-lg font-semibold mb-4">Quick Links</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('welcome') }}" class="hover:text-white">Home</a></li>
                    <li><a href="{{ route('dashboard') }}" class="hover:text-white">Dashboard</a></li>
                    <li><a href="{{ route('tasks.index') }}" class="hover:text-white">Tasks</a></li>
                    <li><a href="{{ route('habits.index') }}" class="hover:text-white">Habits</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h2 class="text-white text-lg font-semibold mb-4">Support</h2>
                <ul class="space-y-2 text-sm">
                    <li><a href={{ route('helpcenter.index') }} class="hover:text-white">Help Center</a></li>
                    <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h2 class="text-white text-lg font-semibold mb-4">Contact</h2>
                <ul class="space-y-2 text-sm">
                    <li>Email: <a href="mailto:support@cataskassistant.com"
                            class="hover:text-white">support@cataskassistant.com</a></li>
                    <li>Twitter: <a href="https://twitter.com" target="_blank"
                            class="hover:text-white">@CATaskAssist</a></li>
                    <li>GitHub: <a href="https://github.com" target="_blank"
                            class="hover:text-white">/ca-task-assistant</a></li>
                </ul>
            </div>

        </div>

        <hr class="border-gray-700 my-8">

        <!-- Footer Bottom -->
        <div class="flex flex-col md:flex-row items-center justify-between text-sm text-gray-500">
            <p>© {{ date('Y') }} Context-Aware Task Assistant. All rights reserved.</p>
            <p>Made with ❤️ by <a href="https://github.com/StenStenSten" target="_blank"
                    class="text-blue-400 hover:underline">Sten-Hendrik Remmel</a></p>
        </div>
    </div>
</footer>