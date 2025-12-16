<?php

namespace App\Services\Seat;

use App\Models\Seat;
use App\Models\SeatLayout;
use Illuminate\Support\Facades\DB;

class GenerateSeatsService
{
    /**
     * Generate seats for a given layout
     *
     * This method:
     * - Deletes existing seats
     * - Regenerates seats deterministically
     * - Runs inside a DB transaction
     */
    public function generate(SeatLayout $layout): void
    {
        DB::transaction(function () use ($layout) {

            // Remove existing seats (safe for now: no bookings)
            $layout->seats()->delete();

            // Fetch sections in a predictable order
            $sectionsByRow = $layout->sections()
                ->orderBy('row_label')
                ->orderBy('order_index')
                ->get()
                ->groupBy('row_label');

            foreach ($sectionsByRow as $rowLabel => $sections) {

                $seatNumber = 1;

                foreach ($sections as $section) {

                    for ($i = 1; $i <= $section->seat_count; $i++) {
                        Seat::create([
                            'seat_layout_id' => $layout->id,
                            'row_label'      => $rowLabel,
                            'seat_number'    => $seatNumber,
                            'label'          => $rowLabel . $seatNumber,
                            'type'           => 'normal',
                            'status'         => 'active',
                        ]);

                        $seatNumber++;
                    }
                }
            }
        });
    }
}
