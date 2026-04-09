<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class JwtService
{
    protected string $algorithm = 'HS256';

    public function __construct(
        protected string $secret = '',
    ) {
        $this->secret = $secret ?: config('app.key');
    }

    public function createToken(User $user, int $ttlSeconds = 900): string
    {
        $now = Carbon::now()->unix();

        $payload = [
            'sub' => $user->getAuthIdentifier(),
            'iat' => $now,
            'exp' => $now + $ttlSeconds,
        ];

        return $this->encode($payload);
    }

    public function createRefreshToken(User $user, int $ttlSeconds = 1209600): string
    {
        $now = Carbon::now()->unix();

        $payload = [
            'sub' => $user->getAuthIdentifier(),
            'iat' => $now,
            'exp' => $now + $ttlSeconds,
            'type' => 'refresh',
        ];

        return $this->encode($payload);
    }

    public function decode(string $token): ?array
    {
        [$header, $payload, $signature] = array_pad(explode('.', $token, 3), 3, null);

        if (! $header || ! $payload || ! $signature) {
            return null;
        }

        $expected = $this->sign($header.'.'.$payload);

        if (! hash_equals($expected, $signature)) {
            return null;
        }

        $data = json_decode($this->base64UrlDecode($payload), true);

        if (! is_array($data)) {
            return null;
        }

        if (isset($data['exp']) && $data['exp'] < Carbon::now()->unix()) {
            return null;
        }

        return $data;
    }

    public function encode(array $payload): string
    {
        $header = $this->base64UrlEncode(json_encode([
            'typ' => 'JWT',
            'alg' => $this->algorithm,
        ], JSON_THROW_ON_ERROR));

        $payload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));

        $signature = $this->sign($header.'.'.$payload);

        return implode('.', [$header, $payload, $signature]);
    }

    protected function sign(string $data): string
    {
        return $this->base64UrlEncode(hash_hmac('sha256', $data, $this->secret, true));
    }

    protected function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    protected function base64UrlDecode(string $data): string
    {
        return base64_decode(strtr($data, '-_', '+/')) ?: '';
    }
}

