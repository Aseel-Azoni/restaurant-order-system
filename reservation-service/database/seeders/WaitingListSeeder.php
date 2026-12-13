<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\WaitingList;
use Illuminate\Database\Seeder;

class WaitingListSeeder extends Seeder
{
    public function run(): void
    {
        // A reservation created from the waiting list (for the "converted" entry).
        $converted = Reservation::where('status', 'pending')
            ->whereDate('reservation_date', '>', today())
            ->first();

        // [name, phone, guests, day offset, start, end, status, reservation id]
        $entries = [
            ['Ahmed Alsaleh',  '0501110001', 4, 1, '18:00', '19:30', 'waiting',   null],
            ['Maha Alqahtani', '0501110002', 2, 1, '20:00', '21:00', 'waiting',   null],
            ['Turki Almutairi', '0501110003', 6, 2, '19:00', '21:00', 'waiting',  null],
            ['Dana Alsayed',   '0501110004', 3, 3, '12:30', '13:30', 'converted', $converted?->id],
            ['Saad Alharbi',   '0501110005', 2, -2, '18:00', '19:00', 'expired',  null],
        ];

        foreach ($entries as [$name, $phone, $guests, $offset, $start, $end, $status, $reservationId]) {
            WaitingList::create([
                'customer_name'    => $name,
                'customer_phone'   => $phone,
                'guests'           => $guests,
                'reservation_date' => today()->addDays($offset)->toDateString(),

                'start_time'       => $start,
                'end_time'         => $end,
                'status'           => $status,
                'reservation_id'   => $reservationId,
            ]);
        }
    }
}