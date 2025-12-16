<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Screen extends Model
{
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'name',
        'status',
    ];

    /* -----------------------------
     | Relationships
     |------------------------------*/

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    /**
     * One seat layout per screen (current design)
     */
    public function seatLayout(): HasOne
    {
        return $this->hasOne(SeatLayout::class);
    }

    /**
     * Access seats THROUGH seat layout
     * (read-only convenience)
     */
    public function seats(): HasManyThrough
    {
        return $this->hasManyThrough(
            Seat::class,
            SeatLayout::class,
            'screen_id',        // FK on seat_layouts
            'seat_layout_id',   // FK on seats
            'id',
            'id'
        );
    }

    /**
     * Screen-slot assignments
     */
    public function screenSlotAssignments()
    {
        return $this->hasMany(ScreenSlotAssignment::class);
    }

    /* -----------------------------
     | Derived helpers (safe)
     |------------------------------*/

    /**
     * Active seats (generated)
     */
    public function activeSeats()
    {
        return $this->seats()->where('status', 'active');
    }

    /**
     * Capacity derived from active seats
     */
    public function getCapacityAttribute(): int
    {
        return $this->activeSeats()->count();
    }

    /**
     * Does this screen have a layout?
     */
    public function hasSeatLayout(): bool
    {
        return $this->seatLayout()->exists();
    }

    /**
     * Temporary rule — UI only
     * (you said no locking yet)
     */
    public function canEditSeats(): bool
    {
        return true;
    }
}
