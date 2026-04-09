<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RoutingService
{
    public function __construct(
        protected ?string $apiKey = null,
    ) {
        $this->apiKey = $this->apiKey ?: config('services.google_routes.key');
    }

    public function optimizeRoute(array $stops): array
    {
        // This is a thin wrapper; plug in Google Routes or another provider.
        // Request format intentionally generic so you can swap providers.
        $response = Http::withToken($this->apiKey)
            ->post(config('services.google_routes.endpoint'), [
                'stops' => $stops,
            ]);

        if ($response->failed()) {
            return [];
        }

        return $response->json();
    }
}

