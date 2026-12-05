<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Services\ReservationService;
use Illuminate\Database\Eloquent\Builder;

class Reservation extends Model
{
    /** @use HasFactory<\Database\Factories\ReservationFactory> */
    use HasFactory;

    // Statuses that occupy a room/table (used by the conflict check).
    public const ACTIVE_STATUSES = ['pending', 'confirmed', 'checked_in'];

    protected $fillable = [
        'table_id', 'room_id', 'customer_name', 'customer_phone',
        'guests', 'reservation_date', 'start_time', 'end_time',
        'status', 'created_by',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'guests'           => 'integer',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
    * Statuses this reservation may move to (used by the UI buttons).
    */
    public function allowedTransitions(): array
    {
        return ReservationService::TRANSITIONS[$this->status] ?? [];
    }

    /**
    * Active reservations that overlap the given time range on the given date.
    */
    public function scopeActiveOverlapping(Builder $query, string $date, string $start, string $end): Builder
    {
        return $query->where('reservation_date', $date)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start);
    }
}
