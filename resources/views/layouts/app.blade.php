<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Movie Watchlist') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Simple Navbar -->
    <nav class="bg-white shadow mb-6">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-bold">Watchlist</a>

            <div class="space-x-4">
                @auth
                    <a href="{{ route('movies.index') }}" class="text-indigo-600 font-medium">
                        Movies
                    </a>
                    <a href="{{ route('series.index') }}" class="text-indigo-600 font-medium">
                        Series
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="text-red-500 font-medium">
                            Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-indigo-600 font-medium">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="text-indigo-600 font-medium">
                        Register
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="max-w-7xl mx-auto px-6">
        @yield('content')
    </main>

</body>
</html>
