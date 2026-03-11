@php
    $languages = [
        'English',
        'Hindi',
        'Malayalam',
        'Tamil',
        'Telugu',
        'Kannada',
        'Marathi',
        'Bengali',
        'Gujarati',
        'Punjabi',
        'Urdu',
        'Spanish',
        'French',
        'German',
        'Italian',
        'Portuguese',
        'Dutch',
        'Arabic',
        'Hebrew',
        'Persian',
        'Chinese (Mandarin)',
        'Japanese',
        'Korean',
        'Thai',
        'Vietnamese',
        'Indonesian',
        'Russian',
        'Ukrainian',
        'Polish',
        'Greek',
        'Turkish',
        'Swedish',
        'Norwegian',
        'Danish',
        'Finnish',
        'Hungarian',
        'Czech',
        'Romanian',
        'Bulgarian',
        'Serbian',
        'Croatian',
        'Swahili',
        'Zulu',
        'Afrikaans',
        'Filipino',
        'Sinhala',
        'Nepali',
        'Burmese',
        'Khmer',
        'Lao',
        'Mongolian',
    ];
@endphp

@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold mb-6">✏ Edit Series</h1>

        <form method="POST" action="{{ route('series.update', $series) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input name="title" value="{{ $series->title }}" class="w-full mb-3 rounded" required>

            {{-- Language --}}
            <div>
                <label class="block text-sm font-medium mb-1">Language</label>
                <select name="language"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Select a language</option>
                    @foreach ($languages as $lang)
                        <option value="{{ $lang }}" {{ old('language') === $lang ? 'selected' : '' }}>
                            {{ $lang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <input name="year" value="{{ $series->year }}" class="w-full mb-3 rounded" required>

            <input type="file" name="poster" class="mb-4">

            <h3 class="font-semibold mb-2">Seasons</h3>
            <div id="seasons" class="space-y-4"></div>

            <button type="button" onclick="addSeason()" class="text-indigo-600 font-medium mb-4">
                ➕ Add Season
            </button>

            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Update Series
            </button>
        </form>
    </div>

    <script>
        let seasonCount = 0;

        function addSeason(name = '', episodes = '') {
            seasonCount++;

            const div = document.createElement('div');
            div.classList.add('border', 'p-4', 'rounded');

            div.innerHTML = `
        <strong>Season</strong>

        <input type="text"
               name="seasons[${seasonCount}][name]"
               placeholder="Season name"
               value="${name}"
               class="w-full mt-2 rounded"
               required>

        <input type="number"
               name="seasons[${seasonCount}][episodes]"
               placeholder="Number of episodes"
               value="${episodes}"
               class="w-full mt-2 rounded"
               required>
    `;

            document.getElementById('seasons').appendChild(div);
        }

        // preload existing seasons
        @foreach ($series->seasons as $season)
            addSeason(
                @json($season->name),
                {{ $season->episodes->count() }}
            );
        @endforeach
    </script>
@endsection
