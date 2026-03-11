<?php

namespace App\Http\Controllers;

use App\Models\Series;
use App\Models\Season;
use Illuminate\Http\Request;

class SeriesController extends Controller
{
    public function index()
    {
        $series = Series::where('user_id', auth()->id())
            ->with('seasons.episodes')
            ->latest()
            ->get();

        return view('series.index', compact('series'));
    }

    public function create()
    {
        return view('series.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'language' => 'required',
            'year' => 'required|digits:4',
            'poster' => 'nullable|image',
            'seasons' => 'required|array|min:1',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $data['user_id'] = auth()->id();

        $series = Series::create($data);

        foreach ($request->seasons as $seasonData) {
            $season = $series->seasons()->create([
                'name' => $seasonData['name'],
                'user_id' => auth()->id(),
            ]);

            for ($i = 1; $i <= $seasonData['episodes']; $i++) {
                $season->episodes()->create([
                    'episode_number' => $i,
                    'user_id' => auth()->id(),
                ]);
            }
        }

        return redirect()->route('series.index')->with('success', 'Series added!');
    }

    public function edit(Series $series)
    {
        abort_if($series->user_id !== auth()->id(), 403);

        $series->load('seasons.episodes');
        return view('series.edit', compact('series'));
    }

    public function update(Request $request, Series $series)
    {
        abort_if($series->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'title' => 'required',
            'language' => 'required',
            'year' => 'required|digits:4',
            'poster' => 'nullable|image',
            'seasons' => 'required|array|min:1',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $series->update($data);

        // Remove old seasons & episodes
        $series->seasons()->delete();

        // Recreate from form
        foreach ($request->seasons as $seasonData) {
            $season = $series->seasons()->create([
                'name' => $seasonData['name'],
                'user_id' => auth()->id(),
            ]);

            for ($i = 1; $i <= $seasonData['episodes']; $i++) {
                $season->episodes()->create([
                    'episode_number' => $i,
                    'user_id' => auth()->id(),
                ]);
            }
        }

        return redirect()->route('series.index')->with('success', 'Series updated!');
    }

    public function destroy(Series $series)
    {
        abort_if($series->user_id !== auth()->id(), 403);
        $series->delete();
        return back()->with('success', 'Series deleted!');
    }

    public function watched()
    {
        $series = Series::where('user_id', auth()->id())
            ->with(['seasons.episodes' => function ($q) {
                $q->where('watched', true);
            }])
            ->get()
            ->filter(
                fn($s) =>
                $s->seasons->sum(fn($season) => $season->episodes->count()) > 0
            );

        return view('series.watched', compact('series'));
    }
}
