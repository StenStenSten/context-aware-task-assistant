<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Context-Aware Assistant') }}</title>

    @vite(['resources/css/app.css'])

    @viteReactRefresh
    @vite(['resources/js/app.jsx'])
</head>

<body class="bg-gray-100 text-gray-900 min-h-screen flex flex-col">
    @include('components.navbar')

    <!-- Main layout wrapper -->
    <div class="flex flex-1">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Page content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

    @include('components.footer')
</body>

</html>