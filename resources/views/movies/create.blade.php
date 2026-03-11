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

    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6">➕ Add Movie</h1>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-4 rounded bg-red-100 text-red-700 px-4 py-3">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Title --}}
            <div>
                <label class="block text-sm font-medium mb-1">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="Inception"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>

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

            {{-- Year --}}
            <div>
                <label class="block text-sm font-medium mb-1">Release Year</label>
                <input type="number" name="year" value="{{ old('year') }}" placeholder="2010"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            {{-- Poster --}}
            <div>
                <label class="block text-sm font-medium mb-1">Poster</label>
                <input type="file" name="poster"
                    class="w-full text-sm text-gray-500
                       file:mr-4 file:py-2 file:px-4
                       file:rounded-lg file:border-0
                       file:text-sm file:font-semibold
                       file:bg-indigo-50 file:text-indigo-700
                       hover:file:bg-indigo-100">
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('movies.index') }}" class="text-gray-600 hover:underline">
                    ← Back
                </a>

                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                    Add Movie
                </button>
            </div>
        </form>
    </div>

@endsection
