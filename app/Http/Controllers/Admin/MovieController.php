<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MovieController extends Controller
{
    /**
     * Display all movies.
     */
    public function index()
    {
        $movies = Movie::orderBy('title')->get();

        return view('admin.movies.index', compact('movies'));
    }

    /**
     * Show the create form.
     */
    public function create()
    {
        $languages = ['Kannada', 'Hindi', 'English', 'Tamil', 'Telugu', 'Malayalam'];

        return view('admin.movies.create', compact('languages'));
    }

    /**
     * Store a new movie.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'language'    => ['required', 'string'],
            'duration'    => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', Rule::in(['active', 'inactive'])],
            'poster'      => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('movies', 'public');
        }

        Movie::create($validated);

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie created successfully.');
    }

    /**
     * Display movie details.
     */
    public function show(Movie $movie)
    {
        return view('admin.movies.show', compact('movie'));
    }

    /**
     * Show edit form.
     */
    public function edit(Movie $movie)
    {
        $languages = ['Kannada', 'Hindi', 'English', 'Tamil', 'Telugu', 'Malayalam'];

        return view('admin.movies.edit', compact('movie', 'languages'));
    }

    /**
     * Update movie.
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'language'    => ['required', 'string'],
            'duration'    => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', Rule::in(['active', 'inactive'])],
            'poster'      => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('poster')) {
            if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }

            $validated['poster'] = $request->file('poster')->store('movies', 'public');
        }

        $movie->update($validated);

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie updated successfully.');
    }

    /**
     * Delete a movie.
     */
    public function destroy(Movie $movie)
    {
        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }

        $movie->delete();

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie deleted successfully.');
    }

    /**
     * AJAX: Toggle status.
     */
    public function toggleStatus(Request $request)
    {
        $validated = $request->validate([
            'id'     => ['required', 'exists:movies,id'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $movie = Movie::findOrFail($validated['id']);
        $movie->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'status'  => $movie->status,
        ]);
    }
}
