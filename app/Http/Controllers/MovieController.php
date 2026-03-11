<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::where('user_id', auth()->id())
            ->where('watched', false)
            ->latest()
            ->get();

        return view('movies.index', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('movies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'language' => 'required',
            'year' => 'required|digits:4',
            'poster' => 'nullable|image',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $data['user_id'] = auth()->id();

        Movie::create($data);

        return redirect()->route('movies.index')->with('success', 'Movie added!');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie)
    {
        abort_if($movie->user_id !== auth()->id(), 403);
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $data = $request->validate([
            'title' => 'required',
            'language' => 'required',
            'year' => 'required|digits:4',
            'poster' => 'nullable|image',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $movie->update($data);

        return redirect()->route('movies.index')->with('success', 'Movie updated!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return back()->with('success', 'Movie deleted!');
    }

    public function toggleWatched(Movie $movie)
    {
        abort_if($movie->user_id !== auth()->id(), 403);

        $movie->update([
            'watched' => ! $movie->watched,
        ]);

        return back();
    }

    public function watched()
    {
        $movies = Movie::where('user_id', auth()->id())
            ->where('watched', true)
            ->latest()
            ->get();

        return view('movies.watched', compact('movies'));
    }
}
