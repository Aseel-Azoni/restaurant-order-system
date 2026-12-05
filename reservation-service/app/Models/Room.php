<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    /** @use HasFactory<\Database\Factories\RoomFactory> */
    use HasFactory;

    protected $fillable = ['name', 'capacity', 'is_active'];

    protected $casts = [
        'capacity'  => 'integer',
        'is_active' => 'boolean',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Whether the room has reservations that have not finished yet.
    */
    public function hasUpcomingReservations(): bool
    {
         return $this->reservations()
            ->whereDate('reservation_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->exists();
    }
}
