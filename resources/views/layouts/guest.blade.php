<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Context-Aware Assistant') }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-6 bg-white rounded-2xl shadow">

        {{-- Back to Home button --}}
        <div class="mb-6">
            <a href="{{ route('welcome') }}"
                class="inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                <!-- Left arrow icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Home
            </a>
        </div>

        {{-- Auth page content --}}
        @yield('content')
    </div>
</body>

</html>