@extends('layouts.app')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-3xl font-bold text-gray-800">
        ✅ Watched Movies
    </h1>

    <a href="{{ route('movies.index') }}"
       class="text-indigo-600 font-medium hover:underline">
        ← Back to Watchlist
    </a>
</div>

<div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-100 text-gray-600 text-sm uppercase">
            <tr>
                <th class="px-6 py-4">Undo</th>
                <th class="px-6 py-4">Poster</th>
                <th class="px-6 py-4">Title</th>
                <th class="px-6 py-4">Language</th>
                <th class="px-6 py-4">Year</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @forelse($movies as $movie)
                <tr class="hover:bg-gray-50 transition opacity-70">
                    {{-- Checkbox --}}
                    <td class="px-6 py-4">
                        <form action="{{ route('movies.toggleWatched', $movie) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input
                                type="checkbox"
                                checked
                                class="w-5 h-5 accent-green-600 cursor-pointer"
                                onchange="this.form.submit()">
                        </form>
                    </td>

                    {{-- Poster --}}
                    <td class="px-6 py-4">
                        @if($movie->poster)
                            <img src="{{ asset('storage/'.$movie->poster) }}"
                                 class="w-16 h-24 object-cover rounded-md shadow">
                        @endif
                    </td>

                    <td class="px-6 py-4 font-semibold line-through">
                        {{ $movie->title }}
                    </td>

                    <td class="px-6 py-4">{{ $movie->language }}</td>
                    <td class="px-6 py-4">{{ $movie->year }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                        No watched movies yet 🍿
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
