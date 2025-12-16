<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeatLayout extends Model
{
    protected $fillable = [
        'screen_id',
    ];

    /**
     * Screen this layout belongs to
     */
    public function screen(): BelongsTo
    {
        return $this->belongsTo(Screen::class);
    }

    /**
     * Sections (rows + left/right)
     */
    public function sections(): HasMany
    {
        return $this->hasMany(SeatSection::class);
    }

    /**
     * Generated seats
     */
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }
}
