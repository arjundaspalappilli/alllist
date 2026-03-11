<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\SeriesController;
use App\Models\Chapter;
use App\Models\Movie;
use App\Models\Episode;


Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Movies (AUTH ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // 🔴 IMPORTANT: custom routes FIRST
    Route::get('/movies/watched', [MovieController::class, 'watched'])
        ->name('movies.watched');

    Route::patch('/movies/{movie}/toggle-watched', [MovieController::class, 'toggleWatched'])
        ->name('movies.toggleWatched');

    // ✅ Resource route LAST
    Route::resource('movies', MovieController::class);

    Route::get('/series/watched', [SeriesController::class, 'watched'])
        ->name('series.watched');

    Route::resource('series', SeriesController::class);

    // ================= EPISODES =================
    Route::patch('/episodes/{episode}/toggle', function (Episode $episode) {
        $episode->update([
            'watched' => ! $episode->watched,
        ]);

        return back();
    })->name('episodes.toggle');

    Route::get('/books/read', [SeriesController::class, 'read'])
        ->name('books.read');

    Route::resource('books', SeriesController::class);

    // ================= CHAPTERS =================
    Route::patch('/chapters/{chapter}/toggle', function (Chapter $chapter) {
        $chapter->update([
            'read' => ! $chapter->read,
        ]);

        return back();
    })->name('chapters.toggle');
});
