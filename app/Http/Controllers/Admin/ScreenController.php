<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screen;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScreenController extends Controller
{
    /**
     * Display list of screens.
     */
    public function index()
    {
        $screens = Screen::with('venue')
            ->orderBy('venue_id')
            ->orderBy('name')
            ->get();

        return view('admin.screens.index', compact('screens'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $venues = Venue::orderBy('name')->get();

        return view('admin.screens.create', compact('venues'));
    }

    /**
     * Store new screen.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'venue_id' => ['required', 'exists:venues,id'],
            'name'     => [
                'required',
                'string',
                'max:255',
                Rule::unique('screens')->where(
                    fn($q) =>
                    $q->where('venue_id', $request->venue_id)
                ),
            ],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status'   => ['required', Rule::in(['active', 'inactive'])],
        ]);

        Screen::create($validated);

        return redirect()
            ->route('admin.screens.index')
            ->with('success', 'Screen created successfully.');
    }

    /**
     * Display screen overview page.
     */
    public function show(Screen $screen)
    {
      

        $screen->load('venue');

        $seats = $screen->seats()
            ->select('id', 'screen_id', 'row_label', 'seat_number', 'type', 'status')
            ->orderBy('row_label')
            ->orderBy('seat_number')
            ->get()
            ->groupBy('row_label');

        return view('admin.screens.show', [
            'screen' => $screen,
            'seats'  => $seats,
        ]);
    }


    /**
     * Show edit form.
     */
    public function edit(Screen $screen)
    {
        $venues = Venue::orderBy('name')->get();

        return view('admin.screens.edit', compact('screen', 'venues'));
    }

    /**
     * Update screen.
     */
    public function update(Request $request, Screen $screen)
    {
        $validated = $request->validate([
            'venue_id' => ['required', 'exists:venues,id'],
            'name'     => [
                'required',
                'string',
                'max:255',
                Rule::unique('screens')
                    ->where(
                        fn($q) =>
                        $q->where('venue_id', $request->venue_id)
                    )
                    ->ignore($screen->id),
            ],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'status'   => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $screen->update($validated);

        return redirect()
            ->route('admin.screens.index')
            ->with('success', 'Screen updated successfully.');
    }

    /**
     * Delete a screen.
     */
    public function destroy(Screen $screen)
    {
        $screen->delete();

        return redirect()
            ->route('admin.screens.index')
            ->with('success', 'Screen deleted successfully.');
    }

    /**
     * AJAX status toggle.
     */
    public function toggleStatus(Request $request)
    {
        $validated = $request->validate([
            'id'     => ['required', 'exists:screens,id'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $screen = Screen::findOrFail($validated['id']);

        $screen->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'status'  => $screen->status,
            'id'      => $screen->id,
        ]);
    }
}
