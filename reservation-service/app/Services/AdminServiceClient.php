<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Talks to Aseel's Admin Service, which issues the login tokens.
 * Everything that depends on the shape of her JSON lives in this class.
 */
class AdminServiceClient
{
    /**
     * Returns ['id' => int, 'name' => string, 'role' => string] when the token is valid,
     * or null when her service rejects it (401/403).
     * Throws RuntimeException when her service is down or answers unexpectedly.
     */
    public function userFromToken(string $token): ?array
    {
        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(5)
                ->get(rtrim(config('services.admin.url'), '/') . '/api/me');
        } catch (ConnectionException $e) {
            Log::warning('Admin service unreachable', ['error' => $e->getMessage()]);

            throw new RuntimeException('Admin service unreachable.', 0, $e);
        }


        if (in_array($response->status(), [401, 403], true)) {
            return null;
        }

        if ($response->failed()) {
            Log::warning('Admin service error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            throw new RuntimeException('Admin service returned HTTP ' . $response->status());
        }

        // Accepts {"id":..,"role":..}, {"data":{..}} or {"user":{..}}.
        $data = $response->json('data') ?? $response->json('user') ?? $response->json();
        $role = $data['role'] ?? null;
        $role = is_array($role) ? ($role['name'] ?? null) : $role;

        if (! isset($data['id']) || ! $role) {
            Log::error('Unexpected /api/me response', ['body' => $response->body()]);

            throw new RuntimeException('Unexpected response from the admin service.');
        }

        return [
            'id'   => (int) $data['id'],
            'name' => (string) ($data['name'] ?? ''),
            'role' => strtolower((string) $role),
        ];
    }
}