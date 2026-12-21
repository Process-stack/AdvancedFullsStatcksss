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
<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
    <div class="flex flex-1 flex-col">
        <x-navbar />
        <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            <header class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 sm:text-3xl">{{ $title }}</h1>
            </header>
            <div class="min-w-0 flex-1">
                <x-alert />
                {{ $slot }}
            </div>
        </main>
    </div>
    <x-footer />
</body>
</html>
