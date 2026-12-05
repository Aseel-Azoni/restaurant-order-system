<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'room_id'          => $this->room_id,
            'room'             => $this->whenLoaded('room', fn () => $this->room?->name),
            'table_id'         => $this->table_id,
            'customer_name'    => $this->customer_name,
            'customer_phone'   => $this->customer_phone,
            'guests'           => $this->guests,
            'reservation_date' => $this->reservation_date->format('Y-m-d'),
            'start_time'       => substr($this->start_time, 0, 5),
            'end_time'         => substr($this->end_time, 0, 5),
            'status'           => $this->status,
            'created_by'       => $this->created_by,
        ];
    }
}
