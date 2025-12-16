<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    protected $fillable = [
        'seat_layout_id',
        'row_label',
        'seat_number',
        'label',
        'type',
        'status',
    ];

    /**
     * Parent layout
     */
    public function layout(): BelongsTo
    {
        return $this->belongsTo(SeatLayout::class, 'seat_layout_id');
    }
}
