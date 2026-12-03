<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    // New -> Sent -> Preparing -> Ready -> Served -> Paid   (Cancelled only while New)
    public const OPEN = ['New', 'Sent', 'Preparing', 'Ready', 'Served'];

    protected $fillable = ['table_id', 'waiter_id', 'reservation_id', 'status'];

    protected $appends = ['total'];

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'table_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function ticket(): HasOne
    {
        return $this->hasOne(KitchenTicket::class);
    }

    public function getTotalAttribute(): float
    {
        return round((float) $this->items->sum(fn ($item) => $item->price * $item->quantity), 2);
    }
}
