@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">👀 Watched Episodes</h1>

@forelse($series as $show)
    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h2 class="text-xl font-bold mb-2">{{ $show->title }}</h2>

        @foreach($show->seasons as $season)
            @if($season->episodes->isNotEmpty())
                <div class="mb-4">
                    <h3 class="font-semibold text-gray-700 mb-2">
                        {{ $season->name }}
                    </h3>

                    <div class="flex flex-wrap gap-2">
                        @foreach($season->episodes as $episode)
                            <span class="px-3 py-1 text-xs rounded bg-green-500 text-white">
                                ✓ Ep {{ $episode->episode_number }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@empty
    <p>No watched episodes yet 🍿</p>
@endforelse
@endsection
