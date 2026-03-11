@extends('layouts.app')

@section('content')

{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">
            🎬 Movie Watchlist
        </h1>
        <p class="text-gray-500 mt-1">
            Movies you plan to watch
        </p>
    </div>

    <a href="{{ route('movies.create') }}"
       class="mt-4 sm:mt-0 inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-lg shadow hover:bg-indigo-700 transition">
        ➕ Add Movie
    </a>
</div>

{{-- Flash Message --}}
@if(session('success'))
    <div class="mb-6 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3">
        {{ session('success') }}
    </div>
@endif

{{-- ================= TO WATCH ================= --}}
<div class="mb-4 flex items-center justify-between">
    <h2 class="text-xl font-semibold text-gray-800">
        📌 To Watch
    </h2>

    <a href="{{ route('movies.watched') }}"
       class="text-sm text-indigo-600 font-medium hover:underline">
        View Watched →
    </a>
</div>

<div class="overflow-x-auto bg-white rounded-xl shadow">
    <table class="w-full border-collapse">
        <thead class="bg-gray-50 text-gray-600 text-sm uppercase">
            <tr>
                <th class="px-6 py-4 w-16 text-center">Done</th>
                <th class="px-6 py-4">Poster</th>
                <th class="px-6 py-4">Title</th>
                <th class="px-6 py-4">Language</th>
                <th class="px-6 py-4">Year</th>
                <th class="px-6 py-4 text-right">Actions</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @forelse($movies as $movie)
                <tr class="hover:bg-gray-50 transition">

                    {{-- Checkbox --}}
                    <td class="px-6 py-4 text-center">
                        <form action="{{ route('movies.toggleWatched', $movie) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input
                                type="checkbox"
                                class="w-5 h-5 accent-indigo-600 cursor-pointer"
                                onchange="this.form.submit()">
                        </form>
                    </td>

                    {{-- Poster --}}
                    <td class="px-6 py-4">
                        @if($movie->poster)
                            <img src="{{ asset('storage/'.$movie->poster) }}"
                                 class="w-14 h-20 object-cover rounded-md shadow">
                        @else
                            <div class="w-14 h-20 bg-gray-200 rounded-md flex items-center justify-center text-gray-400 text-xs">
                                No Image
                            </div>
                        @endif
                    </td>

                    {{-- Details --}}
                    <td class="px-6 py-4 font-semibold text-gray-800">
                        {{ $movie->title }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $movie->language }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $movie->year }}
                    </td>

                    {{-- Actions --}}
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('movies.edit', $movie) }}"
                           class="inline-flex items-center px-3 py-1.5 text-sm bg-yellow-400 text-white rounded hover:bg-yellow-500">
                            Edit
                        </a>

                        <form action="{{ route('movies.destroy', $movie) }}"
                              method="POST"
                              class="inline-block"
                              onsubmit="return confirm('Delete this movie?')">
                            @csrf
                            @method('DELETE')
                            <button
                                class="inline-flex items-center px-3 py-1.5 text-sm bg-red-500 text-white rounded hover:bg-red-600">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <div class="text-4xl mb-2">🎥</div>
                        <p class="font-medium">No movies in your watchlist</p>
                        <p class="text-sm">Add a movie to get started</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
