@props(['title' => 'Home'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900">
    <div class="min-h-screen md:flex">
        <x-navbar />
        <main class="min-w-0 flex-1">
            <header class="border-b border-gray-200 bg-white px-4 py-5 sm:px-6 lg:px-8">
                <h1 class="text-xl font-semibold text-gray-900">{{ $title }}</h1>
            </header>
            <div class="p-4 sm:p-6 lg:p-8">
                <x-alert />
                {{ $slot }}
            </div>
        </main>
    </div>
    <x-footer />
</body>
</html>
