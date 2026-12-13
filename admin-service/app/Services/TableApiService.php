<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Talks to the Order Service (tables live there). Every call carries the
 * Sanctum token issued by this Admin Service.
 */
class TableApiService
{
    public function all(?string $status = null): array
    {
        return $this->send('GET', '/api/tables', $status ? ['status' => $status] : []);
    }

    public function find(int|string $id): array
    {
        return $this->send('GET', "/api/tables/{$id}");
    }

    public function create(array $data): array
    {
        return $this->send('POST', '/api/tables', $data);
    }

    public function update(int|string $id, array $data): array
    {
        return $this->send('PUT', "/api/tables/{$id}", $data);
    }

    public function delete(int|string $id): array
    {
        return $this->send('DELETE', "/api/tables/{$id}");
    }

    protected function client(): PendingRequest
    {
        return Http::withToken($this->token())
            ->acceptJson()
            ->timeout(5)
            ->baseUrl(rtrim((string) config('services.order.url'), '/'));
    }

    // One API token per login session, created the first time it is needed.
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

        // Token missing or revoked: issue a new one and try once more.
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
