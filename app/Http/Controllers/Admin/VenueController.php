<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    /**
     * Display a listing of venues.
     */
    public function index()
    {
        $venues = Venue::orderBy('name')->get();

        return view('admin.venues.index', compact('venues'));
    }

    /**
     * Show the form for creating a new venue.
     */
    public function create()
    {
        return view('admin.venues.create');
    }

    /**
     * Store a newly created venue.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255', 'unique:venues,name'],
            'address' => ['nullable', 'string'],
        ]);

        Venue::create([
            'name'    => $validated['name'],
            'address' => $validated['address'] ?? null,
            'active'  => $request->boolean('active'),
        ]);

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'Venue created successfully.');
    }

    /**
     * Show the form for editing a venue.
     */
    public function edit(Venue $venue)
    {
        return view('admin.venues.edit', compact('venue'));
    }

    /**
     * Update a venue.
     */
    public function update(Request $request, Venue $venue)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255', 'unique:venues,name,' . $venue->id],
            'address' => ['nullable', 'string'],
        ]);

        $venue->update($validated);

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'Venue updated successfully.');
    }

    /**
     * Delete a venue.
     */
    public function destroy(Venue $venue)
    {
        $venue->delete();

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'Venue deleted successfully.');
    }
}
