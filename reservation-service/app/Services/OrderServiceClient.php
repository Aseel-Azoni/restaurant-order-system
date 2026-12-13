<?php

namespace App\Services;

use App\Models\Reservation;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Illuminate\Http\Client\Response;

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

    /**
    * All restaurant tables: [['id' => 1, 'number' => 1, 'seats' => 4, 'status' => 'free'], ...].
    * Throws RuntimeException when the Order Service is down or answers with an error.
    */
    public function tables(?string $token = null): array
    {
        return $this->get('/api/tables', $token)->json('data') ?? [];
    }

    /**
    * One table, or null when the Order Service says it does not exist.
    */
    public function table(int $id, ?string $token = null): ?array
    {
        $response = $this->get('/api/tables/' . $id, $token, allowNotFound: true);

        return $response->status() === 404 ? null : $response->json('data');
    }

    private function get(string $path, ?string $token, bool $allowNotFound = false): Response
    {
        try {
            $response = Http::withToken((string) ($token ?? config('services.order.token')))
                ->acceptJson()
                ->timeout(5)
                ->get(rtrim(config('services.order.url'), '/') . $path);
        } catch (ConnectionException $e) {
            Log::warning('Order service unreachable', ['path' => $path, 'error' => $e->getMessage()]);

            throw new RuntimeException('Order service unreachable.', 0, $e);
        }

        if ($response->failed() && ! ($allowNotFound && $response->status() === 404)) {
            Log::warning('Order service error', ['path' => $path, 'status' => $response->status()]);

            throw new RuntimeException('Order service returned HTTP ' . $response->status());
        }

        return $response;
    }
}