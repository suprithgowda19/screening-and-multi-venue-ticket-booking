<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Screen extends Model
{
    use HasFactory;

    protected $fillable = [
        'venue_id',
        'name',

        'status',
    ];

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    public function screenSlotAssignments()
    {
        return $this->hasMany(ScreenSlotAssignment::class);
    }
    public function activeSeats()
    {
        return $this->seats()->where('status', 'active');
    }

    public function canEditSeats(): bool
    {
        return true; // later: return ! $this->hasBookings();
    }
    public function getCapacityAttribute(): int
    {
        return $this->activeSeats()->count();
    }
    public function hasSeatLayout(): bool
    {
        return $this->seats()->exists();
    }
}
