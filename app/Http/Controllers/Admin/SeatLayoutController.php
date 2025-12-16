<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeatLayout;
use Illuminate\Http\Request;

class SeatLayoutController extends Controller
{
    /**
     * Create seat layout for a screen
     */
    public function store(Request $request)
    {
        $layout = SeatLayout::create([
            'screen_id' => $request->screen_id,
        ]);

        return redirect()
            ->route('admin.seat-layouts.show', $layout->id)
            ->with('success', 'Seat layout created.');
    }

    /**
     * Show seat layout editor (Blade)
     */
    public function show(SeatLayout $seatLayout)
    {
        $seatLayout->load([
            'sections' => fn ($q) =>
                $q->orderBy('row_label')->orderBy('order_index'),

            'seats' => fn ($q) =>
                $q->orderBy('row_label')->orderBy('seat_number'),
        ]);

        return view('admin.seat-layouts.show', [
            'layout'     => $seatLayout,
            'sections'   => $seatLayout->sections,
            'seatsByRow' => $seatLayout->seats->groupBy('row_label'),
        ]);
    }
}
