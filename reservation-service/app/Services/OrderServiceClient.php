<?php

namespace App\Services;

use App\Models\Reservation;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Talks to Hadeel's Order Service over HTTP.
 */
class OrderServiceClient
{
    /**
     * Creates an order for a booked table, linked to the reservation.
     * Returns the new order id. Throws RuntimeException on any failure.
     */
    public function createForReservation(Reservation $reservation, int $waiterId, ?string $token = null): int
    {
        try {
            $response = Http::withToken((string) ($token ?? config('services.order.token')))
                ->acceptJson()
                ->timeout(5)
                ->post(rtrim(config('services.order.url'), '/') . '/api/orders', [
                    'table_id'       => $reservation->table_id,
                    'reservation_id' => $reservation->id,
                    'waiter_id'      => $waiterId,
                ]);
        } catch (ConnectionException $e) {
            Log::warning('Order service unreachable', [

                'reservation' => $reservation->id,
                'error'       => $e->getMessage(),
            ]);

            throw new RuntimeException('Order service unreachable.', 0, $e);
        }

        if ($response->failed()) {
            Log::warning('Order service rejected the request', [
                'reservation' => $reservation->id,
                'status'      => $response->status(),
                'body'        => $response->body(),
            ]);

            throw new RuntimeException('Order service returned HTTP ' . $response->status());
        }

        // Agree the exact response shape with Hadeel (task 0.1).
        return (int) ($response->json('data.id') ?? $response->json('id'));
    }
}