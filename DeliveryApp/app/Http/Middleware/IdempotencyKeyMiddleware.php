<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class IdempotencyKeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('Idempotency-Key');

        if (! $key) {
            return response()->json(['message' => 'Idempotency-Key header is required.'], Response::HTTP_BAD_REQUEST);
        }

        $cacheKey = $this->buildCacheKey($request, $key);

        if (Cache::has($cacheKey)) {
            return response()->json(Cache::get($cacheKey));
        }

        /** @var \Symfony\Component\HttpFoundation\Response $response */
        $response = $next($request);

        if ($response->isSuccessful()) {
            Cache::put($cacheKey, json_decode($response->getContent(), true), now()->addMinutes(10));
        }

        return $response;
    }

    protected function buildCacheKey(Request $request, string $key): string
    {
        $userId = optional($request->user())->getAuthIdentifier();

        return sprintf(
            'idempotency:%s:%s:%s',
            $userId ?? 'guest',
            $request->method(),
            $key
        );
    }
}

