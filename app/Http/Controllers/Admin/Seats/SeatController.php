<?php

namespace App\Http\Controllers\Admin\Seats;

use App\Http\Controllers\Controller;
use App\Models\Screen;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeatController extends Controller
{
    /**
     * Show create layout form
     */
    public function create(Screen $screen)
    {
        if (! $screen->canEditSeats()) {
            abort(403, 'Seat layout is locked.');
        }

        return view('admin.seats.create', compact('screen'));
    }

    /**
     * Store seat layout (atomic rebuild)
     */
    public function store(Request $request, Screen $screen)
    {
        if (! $screen->canEditSeats()) {
            abort(403, 'Seat layout is locked.');
        }

        $data = $request->validate([
            'rows'              => ['required', 'array', 'min:1'],
            'rows.*.row_label'  => ['required', 'string', 'max:5'],
            'rows.*.seat_count' => ['required', 'integer', 'min:1', 'max:50'],
            'rows.*.type'       => ['required', 'in:regular,vip,blocked'],
        ]);

        // 🔒 Enforce unique row labels (case-insensitive)
        $labels = collect($data['rows'])
            ->map(fn ($row) => strtoupper(trim($row['row_label'])));

        if ($labels->count() !== $labels->unique()->count()) {
            return back()
                ->withErrors([
                    'rows' => 'Duplicate row labels are not allowed. Each row must be unique.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($data, $screen) {

            $screen->seats()->delete();

            $payload = [];

            foreach ($data['rows'] as $row) {
                $rowLabel = strtoupper(trim($row['row_label']));

                for ($i = 1; $i <= $row['seat_count']; $i++) {
                    $payload[] = [
                        'screen_id'   => $screen->id,
                        'row_label'   => $rowLabel,
                        'seat_number' => $i,
                        'type'        => $row['type'],
                        'status'      => 'active',
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ];
                }
            }

            Seat::insert($payload);
        });

        return redirect()
            ->route('admin.screens.show', $screen)
            ->with('success', 'Seat layout created successfully.');
    }

    /**
     * Show edit layout form
     */
    public function edit(Screen $screen)
    {
        if (! $screen->canEditSeats()) {
            abort(403, 'Seat layout is locked.');
        }

        $seats = $screen->seats()
            ->orderBy('row_label')
            ->orderBy('seat_number')
            ->get()
            ->groupBy('row_label');

        return view('admin.seats.edit', compact('screen', 'seats'));
    }

    /**
     * Update seat layout (atomic rebuild)
     */
    public function update(Request $request, Screen $screen)
    {
        if (! $screen->canEditSeats()) {
            abort(403, 'Seat layout is locked.');
        }

        $data = $request->validate([
            'rows'              => ['required', 'array', 'min:1'],
            'rows.*.row_label'  => ['required', 'string', 'max:5'],
            'rows.*.seat_count' => ['required', 'integer', 'min:1', 'max:50'],
            'rows.*.type'       => ['required', 'in:regular,vip,blocked'],
        ]);

        $labels = collect($data['rows'])
            ->map(fn ($row) => strtoupper(trim($row['row_label'])));

        if ($labels->count() !== $labels->unique()->count()) {
            return back()
                ->withErrors([
                    'rows' => 'Duplicate row labels are not allowed. Each row must be unique.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($data, $screen) {

            $screen->seats()->delete();

            $payload = [];

            foreach ($data['rows'] as $row) {
                $rowLabel = strtoupper(trim($row['row_label']));

                for ($i = 1; $i <= $row['seat_count']; $i++) {
                    $payload[] = [
                        'screen_id'   => $screen->id,
                        'row_label'   => $rowLabel,
                        'seat_number' => $i,
                        'type'        => $row['type'],
                        'status'      => 'active',
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ];
                }
            }

            Seat::insert($payload);
        });

        return redirect()
            ->route('admin.screens.show', $screen)
            ->with('success', 'Seat layout updated successfully.');
    }
}
