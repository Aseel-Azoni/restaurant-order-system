<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Talks to the Reservation Service (rooms live there). Every call carries
 * the Sanctum token issued by this Admin Service.
 */
class RoomApiService
{
    public function all(): array
    {
        return $this->send('GET', '/api/rooms');
    }

    // The Reservation Service has no "show" endpoint, so look the room up in the list.
    public function find(int|string $id): array
    {
        $res = $this->all();

        if (! $res['ok']) {
            return $res;
        }

        $room = collect($res['data'] ?? [])->firstWhere('id', (int) $id);

        if (! $room) {
            return ['ok' => false, 'status' => 404, 'unavailable' => false, 'data' => null, 'message' => null, 'errors' => []];
        }

        $res['data'] = $room;

        return $res;
    }

    public function create(array $data): array
    {
        return $this->send('POST', '/api/rooms', $data);
    }

    public function update(int|string $id, array $data): array
    {
        return $this->send('PUT', "/api/rooms/{$id}", $data);
    }

    public function delete(int|string $id): array
    {
        return $this->send('DELETE', "/api/rooms/{$id}");
    }

    protected function client(): PendingRequest
    {
        return Http::withToken($this->token())
            ->acceptJson()
            ->timeout(5)
            ->baseUrl(rtrim((string) config('services.reservation.url'), '/'));
    }

    protected function token(bool $refresh = false): string
    {
        if ($refresh || ! session()->has('api_token')) {
            session(['api_token' => auth()->user()->createToken('web-session')->plainTextToken]);
        }

        return session('api_token');
    }

    protected function send(string $method, string $path, array $payload = [], bool $retry = true): array
    {
        try {
            $response = $this->client()->send(
                $method,
                $path,
                $method === 'GET' ? ['query' => $payload] : ['json' => $payload]
            );
        } catch (ConnectionException $e) {
            return ['ok' => false, 'status' => 0, 'unavailable' => true, 'data' => null, 'message' => null, 'errors' => []];
        }

        if ($response->status() === 401 && $retry) {
            $this->token(true);

            return $this->send($method, $path, $payload, false);
        }

        $body = $response->json() ?? [];

        return [
            'ok'          => $response->successful(),
            'status'      => $response->status(),
            'unavailable' => false,
            'data'        => $body['data'] ?? null,
            'message'     => $body['message'] ?? null,
            'errors'      => $body['errors'] ?? [],
        ];
    }
}
