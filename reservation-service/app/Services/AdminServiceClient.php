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
     * Logs in with email and password.
     * Returns ['token' => string, 'user' => ['id', 'name', 'role']], or null for wrong credentials.
     * Throws RuntimeException when her service is down or answers unexpectedly.
     */
    public function login(string $email, string $password): ?array
    {
        try {
            $response = Http::acceptJson()
                ->timeout(5)
                ->post($this->url('/api/login'), ['email' => $email, 'password' => $password]);
        } catch (ConnectionException $e) {
            Log::warning('Admin service unreachable', ['error' => $e->getMessage()]);

            throw new RuntimeException('Admin service unreachable.', 0, $e);
        }

        // Wrong credentials (401) or invalid input (422).
        if (in_array($response->status(), [401, 422], true)) {
            return null;
        }

        if ($response->failed()) {
            // The body is not logged here: it could contain a token.
            Log::warning('Admin service login error', ['status' => $response->status()]);

            throw new RuntimeException('Admin service returned HTTP ' . $response->status());
        }

        $token = $response->json('token');
        $user  = $this->normalizeUser((array) $response->json('user'));

        if (! $token || ! $user) {
            Log::error('Unexpected /api/login response');

            throw new RuntimeException('Unexpected response from the admin service.');
        }

        return ['token' => $token, 'user' => $user];
    }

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
                ->get($this->url('/api/me'));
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
        $user = $this->normalizeUser((array) $data);

        if (! $user) {
            Log::error('Unexpected /api/me response', ['body' => $response->body()]);

            throw new RuntimeException('Unexpected response from the admin service.');
        }

        return $user;
    }

    /**
     * Revokes the token in the Admin Service. Best effort: a failure is ignored,
     * because the local session is destroyed anyway.
     */
    public function logout(string $token): void
    {
        try {
            Http::withToken($token)->acceptJson()->timeout(5)->post($this->url('/api/logout'));
        } catch (ConnectionException $e) {
            Log::warning('Admin service unreachable during logout', ['error' => $e->getMessage()]);
        }
    }

    private function normalizeUser(array $data): ?array
    {
        $role = $data['role'] ?? null;
        $role = is_array($role) ? ($role['name'] ?? null) : $role;

        if (! isset($data['id']) || ! $role) {
            return null;
        }

        return [
            'id'   => (int) $data['id'],
            'name' => (string) ($data['name'] ?? ''),
            'role' => strtolower((string) $role),
        ];
    }

    private function url(string $path): string
    {
        return rtrim(config('services.admin.url'), '/') . $path;
    }
}