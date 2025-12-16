<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'attendee_id',
        'screen_slot_assignment_id',
        'status',
        'total_amount',
        'qr_token',
        'scanned_at',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    // -------------------------
    // Relationships
    // -------------------------

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function show()
    {
        return $this->belongsTo(ScreenSlotAssignment::class, 'screen_slot_assignment_id');
    }

    public function attendee()
    {
        return $this->belongsTo(User::class, 'attendee_id');
    }

    // -------------------------
    // State helpers (clean API)
    // -------------------------

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function markConfirmed(): void
    {
        $this->update(['status' => 'confirmed']);
    }

    public function markScanned(): void
    {
        $this->update(['scanned_at' => now()]);
    }
}
