<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeatSection extends Model
{
    protected $fillable = [
        'seat_layout_id',
        'row_label',
        'section',
        'seat_count',
        'order_index',
    ];

    /**
     * Parent layout
     */
    public function layout(): BelongsTo
    {
        return $this->belongsTo(SeatLayout::class, 'seat_layout_id');
    }
}
