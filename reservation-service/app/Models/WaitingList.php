<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaitingList extends Model
{
    /** @use HasFactory<\Database\Factories\WaitingListFactory> */
    use HasFactory;

    protected $table = 'waiting_list';

    protected $fillable = [
        'customer_name', 'customer_phone', 'guests',
        'reservation_date', 'start_time', 'end_time',
        'status', 'reservation_id',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'guests'           => 'integer',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }
}
