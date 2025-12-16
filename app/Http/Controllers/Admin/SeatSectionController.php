<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SeatLayout\StoreSeatSectionRequest;
use App\Models\SeatLayout;
use App\Services\Seat\GenerateSeatsService;
use Illuminate\Database\QueryException;

class SeatSectionController extends Controller
{
    /**
     * Store a newly created seat section
     */
    public function store(
        StoreSeatSectionRequest $request,
        SeatLayout $seatLayout,
        GenerateSeatsService $generateSeats
    ) {
        try {
            $seatLayout->sections()->create($request->validated());
        } catch (QueryException $e) {
            /**
             * DB-level unique constraint safety net
             * (handles race conditions + bad edge cases)
             */
            return back()
                ->withErrors([
                    'row_label' => 'This row and section already exist for this layout.',
                ])
                ->withInput();
        }

        /**
         * IMPORTANT:
         * This service MUST be idempotent.
         * It should only generate missing seats,
         * not duplicate existing ones.
         */
        $generateSeats->generate($seatLayout);

        return redirect()
            ->route('admin.seat-layouts.show', $seatLayout->id)
            ->with('success', 'Seat section added successfully.');
    }

    /**
     * Delete an existing seat section
     */
    public function destroy(SeatLayout $seatLayout, int $sectionId)
    {
        // Optional hard safety (recommended)
        // abort_if($seatLayout->is_finalized, 403);

        $seatLayout->sections()
            ->whereKey($sectionId)
            ->delete();

        return redirect()
            ->route('admin.seat-layouts.show', $seatLayout->id)
            ->with('success', 'Seat section deleted.');
    }
}
