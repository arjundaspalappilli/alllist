<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Movie Watchlist') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white text-black flex flex-col">

    <!-- Navbar -->
    <header class="w-full px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Alllist</h1>

        <nav class="space-x-4">
            @guest
                <a href="{{ route('login') }}"
                    class="px-4 py-2 rounded-lg bg-white text-indigo-700 font-semibold hover:bg-gray-100 transition">
                    Login
                </a>
                <a href="{{ route('register') }}"
                    class="px-4 py-2 rounded-lg bg-white text-indigo-700 font-semibold hover:bg-gray-100 transition">
                    Sign Up
                </a>
            @endguest
        </nav>
    </header>

    <!-- Hero Section -->
    <main class="flex-1 flex items-center justify-center text-center px-6">
        <div class="max-w-2xl">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                Your Personal Movie Watchlist
            </h2>

            <p class="text-lg text-black mb-8">
                Keep track of movies you love, want to watch, and never forget what’s next.
            </p>
        </div>
    </main>

</body>

</html>
