<?php

namespace App\Http\Controllers\Api;

use App\Events\OrderLocationUpdated;
use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DriverLocationController extends Controller
{
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_latitude' => ['required', 'numeric'],
            'current_longitude' => ['required', 'numeric'],
            'order_id' => ['nullable', 'integer', 'exists:orders,id'],
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();

        /** @var \App\Models\Driver $driver */
        $driver = Driver::firstOrCreate(['user_id' => $user->id]);

        $driver->fill([
            'current_latitude' => $data['current_latitude'],
            'current_longitude' => $data['current_longitude'],
        ])->save();

        if (! empty($data['order_id'])) {
            $order = $driver->orders()->where('orders.id', $data['order_id'])->first();

            if ($order) {
                event(new OrderLocationUpdated(
                    $order,
                    (float) $data['current_latitude'],
                    (float) $data['current_longitude'],
                ));
            }
        }

        return response()->json([
            'driver' => $driver->fresh(),
        ]);
    }

    public function toggleAvailability(Request $request): JsonResponse
    {
        $data = $request->validate([
            'is_available' => ['required', 'boolean'],
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();

        /** @var \App\Models\Driver $driver */
        $driver = Driver::firstOrCreate(['user_id' => $user->id]);

        $driver->is_available = $data['is_available'];
        $driver->save();

        return response()->json([
            'driver' => $driver->fresh(),
        ]);
    }
}

