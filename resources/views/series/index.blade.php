@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">📺 Series Watchlist</h1>
        <p class="text-gray-500">Track episodes season by season</p>
    </div>

    <a href="{{ route('series.create') }}"
       class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-lg shadow hover:bg-indigo-700 transition">
        ➕ Add Series
    </a>
</div>

{{-- Flash --}}
@if(session('success'))
    <div class="mb-6 rounded bg-green-100 text-green-800 px-4 py-3">
        {{ session('success') }}
    </div>
@endif

{{-- Series Cards --}}
<div class="space-y-6">

@forelse($series as $show)

<div class="bg-white rounded-xl shadow p-6">

    {{-- Title + Status --}}
    <div class="flex justify-between items-center mb-4">
        <div class="flex gap-4">
            {{-- Poster --}}
            @if($show->poster)
                <img src="{{ asset('storage/'.$show->poster) }}"
                     class="w-20 h-28 rounded object-cover shadow">
            @else
                <div class="w-20 h-28 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">
                    No Image
                </div>
            @endif

            <div>
                <h2 class="text-xl font-bold">{{ $show->title }}</h2>
                <p class="text-sm text-gray-600">
                    {{ $show->language }} • {{ $show->year }}
                </p>

                {{-- Completion --}}
                @if($show->isFullyWatched())
                    <span class="inline-block mt-1 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                        ✅ Completed
                    </span>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex gap-2">
            <a href="{{ route('series.edit', $show) }}"
               class="px-3 py-1 text-sm bg-yellow-400 text-white rounded hover:bg-yellow-500">
                Edit
            </a>

            <form action="{{ route('series.destroy', $show) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this series?')">
                @csrf
                @method('DELETE')
                <button class="px-3 py-1 text-sm bg-red-500 text-white rounded hover:bg-red-600">
                    Delete
                </button>
            </form>
        </div>
    </div>

    {{-- Seasons & Episodes --}}
    <div class="space-y-4">
        @foreach($show->seasons as $season)
            <div>
                <h3 class="font-semibold text-gray-700 mb-2">
                    {{ $season->name }}
                </h3>

                <div class="flex flex-wrap gap-2">
                    @foreach($season->episodes as $episode)
                        <form method="POST" action="{{ route('episodes.toggle', $episode) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                title="{{ $episode->watched ? 'Click to unwatch' : 'Click to mark watched' }}"
                                class="px-3 py-1 text-xs rounded transition border
                                {{ $episode->watched
                                    ? 'bg-green-500 text-white hover:bg-red-500'
                                    : 'bg-gray-200 hover:bg-gray-300' }}">
                                {{ $episode->watched
                                    ? '✓ Ep '.$episode->episode_number
                                    : 'Ep '.$episode->episode_number }}
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

</div>

@empty
<div class="text-center py-16 text-gray-500">
    <div class="text-4xl mb-3">📭</div>
    <p class="font-medium">No series added yet</p>
    <p class="text-sm">Click “Add Series” to get started</p>
</div>
@endforelse

</div>

{{-- Watched Page --}}
<div class="mt-10 text-right">
    <a href="{{ route('series.watched') }}"
       class="text-indigo-600 font-medium hover:underline">
        View Completed Series →
    </a>
</div>

@endsection
